<?php

namespace Kirby\PhpCs\Fixer;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\FixerDefinition\CodeSample;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\FixerDefinition\FixerDefinitionInterface;
use PhpCsFixer\Tokenizer\Analyzer\Analysis\NamespaceUseAnalysis;
use PhpCsFixer\Tokenizer\Analyzer\AttributeAnalyzer;
use PhpCsFixer\Tokenizer\Analyzer\FullyQualifiedNameAnalyzer;
use PhpCsFixer\Tokenizer\CT;
use PhpCsFixer\Tokenizer\Token;
use PhpCsFixer\Tokenizer\Tokens;
use SplFileInfo;

/**
 * Moves PHPUnit hook methods (`#[Before]`, `#[After]` …) next to the
 * template method they run with. `ordered_class_elements` only knows
 * `setUp()`, `tearDown()` and the like, by their name.
 */
final class PhpUnitHookMethodOrderFixer extends AbstractFixer
{
	/**
	 * The PHPUnit block: set-up hooks go before
	 * their template method, tear-down hooks after it
	 */
	private const ORDER = [
		'#[BeforeClass]',
		'setupbeforeclass',
		'dosetupbeforeclass',
		'teardownafterclass',
		'doteardownafterclass',
		'#[AfterClass]',
		'#[Before]',
		'setup',
		'dosetup',
		'#[PreCondition]',
		'assertpreconditions',
		'assertpostconditions',
		'#[PostCondition]',
		'teardown',
		'doteardown',
		'#[After]'
	];

	protected function applyFix(SplFileInfo $file, Tokens $tokens): void
	{
		$names = new FullyQualifiedNameAnalyzer($tokens);

		for ($index = 1; $index < $tokens->count(); $index++) {
			if ($tokens[$index]->isClassy() === false) {
				continue;
			}

			$index    = $tokens->getNextTokenOfKind($index, ['{']);
			$elements = $this->elements($tokens, $index, $names);

			if ($elements === []) {
				continue;
			}

			$sorted = $this->sort($elements);

			if ($sorted !== $elements) {
				$this->write($tokens, $elements, $sorted);
			}

			$index = $elements[array_key_last($elements)]['end'];
		}
	}

	/**
	 * Splits a class body into its members, each from the end of the
	 * previous member to its own end, like `ordered_class_elements`
	 *
	 * @return list<array{start: int, end: int, key: string|null, method: bool}>
	 */
	private function elements(
		Tokens $tokens,
		int $open,
		FullyQualifiedNameAnalyzer $names
	): array {
		$elements = [];
		$start    = $open + 1;

		while (true) {
			$hook = null;

			for ($index = $start;; $index++) {
				$token = $tokens[$index];

				if ($token->isGivenKind(T_ATTRIBUTE) === true) {
					$hook ??= $this->hook($tokens, $index, $names);
					$index  = $tokens->findBlockEnd(Tokens::BLOCK_TYPE_ATTRIBUTE, $index);
					continue;
				}

				// end of the class body
				if ($token->equals('}') === true) {
					return $elements;
				}

				if ($token->isGivenKind([CT::T_USE_TRAIT, T_CASE, T_CONST, T_VARIABLE, T_FUNCTION]) === true) {
					break;
				}
			}

			$key    = null;
			$method = false;

			if ($tokens[$index]->isGivenKind(T_FUNCTION) === true) {
				$name   = $tokens[$tokens->getNextMeaningfulToken($index)]->getContent();
				$key    = strtolower($name);
				$method = str_starts_with($name, '__') === false;

				// PHPUnit ignores hook attributes on template methods
				if (in_array($key, self::ORDER, true) === false) {
					$key = $hook;
				}
			}

			$end        = $this->end($tokens, $index);
			$elements[] = [
				'start'  => $start,
				'end'    => $end,
				'key'    => $key,
				'method' => $method && $key === null
			];

			$start = $end + 1;
		}
	}

	/**
	 * Returns the last token of a member, including
	 * a comment that trails it on the same line
	 */
	private function end(Tokens $tokens, int $index): int
	{
		$index = $tokens->getNextTokenOfKind($index, ['(', '{', ';', [CT::T_PROPERTY_HOOK_BRACE_OPEN]]);

		if ($tokens[$index]->equals('(') === true) {
			$index = $tokens->findBlockEnd(Tokens::BLOCK_TYPE_PARENTHESIS, $index);
			$index = $tokens->getNextTokenOfKind($index, ['{', ';']);
		}

		if ($tokens[$index]->equals('{') === true) {
			$index = $tokens->findBlockEnd(Tokens::BLOCK_TYPE_BRACE, $index);
		}

		if ($tokens[$index]->isGivenKind(CT::T_PROPERTY_HOOK_BRACE_OPEN) === true) {
			$index = $tokens->findBlockEnd(Tokens::BLOCK_TYPE_PROPERTY_HOOK, $index);
		}

		while (
			$tokens[$index + 1]->isWhitespace(" \t") === true ||
			$tokens[$index + 1]->isComment() === true
		) {
			$index++;
		}

		return $tokens[$index]->isWhitespace() === true ? $index - 1 : $index;
	}

	public function getDefinition(): FixerDefinitionInterface
	{
		return new FixerDefinition(
			'PHPUnit hook methods must sit next to the template method they run with.',
			[
				new CodeSample(
					"<?php\nuse PHPUnit\\Framework\\Attributes\\After;\n\nclass FooTest extends TestCase\n{\n\tprotected function setUp(): void\n\t{\n\t}\n\n\tprotected function tearDown(): void\n\t{\n\t}\n\n\tpublic function testFoo(): void\n\t{\n\t}\n\n\t#[After]\n\tprotected function tearDownFoo(): void\n\t{\n\t}\n}\n"
				)
			]
		);
	}

	public function getName(): string
	{
		return 'Kirby/php_unit_hook_method_order';
	}

	/**
	 * Runs after `ordered_class_elements` (65) and
	 * `php_unit_data_provider_method_order` (64), which move
	 * the methods, and before `class_attributes_separation` (55)
	 */
	public function getPriority(): int
	{
		return 60;
	}

	/**
	 * Returns the hook an attribute block declares, if any
	 */
	private function hook(
		Tokens $tokens,
		int $index,
		FullyQualifiedNameAnalyzer $names
	): string|null {
		$prefix = 'PHPUnit\Framework\Attributes\\';

		foreach (AttributeAnalyzer::collectOne($tokens, $index)->getAttributes() as $attribute) {
			$name = $names->getFullyQualifiedName(
				$attribute['name'],
				$attribute['start'],
				NamespaceUseAnalysis::TYPE_CLASS
			);

			if (str_starts_with($name, $prefix) === false) {
				continue;
			}

			$key = '#[' . substr($name, strlen($prefix)) . ']';

			if (in_array($key, self::ORDER, true) === true) {
				return $key;
			}
		}

		return null;
	}

	public function isCandidate(Tokens $tokens): bool
	{
		return
			$tokens->isTokenKindFound(T_ATTRIBUTE) === true &&
			$tokens->isAnyTokenKindsFound(Token::getClassyTokenKinds()) === true;
	}

	/**
	 * Moves the hook methods into the PHPUnit block, which starts at
	 * the first template method or else before the first other method
	 */
	private function sort(array $elements): array
	{
		$block  = [];
		$others = [];
		$hooks  = false;
		$first  = null;
		$method = null;

		foreach ($elements as $element) {
			if ($element['key'] === null) {
				if ($element['method'] === true) {
					$method ??= count($others);
				}

				$others[] = $element;
				continue;
			}

			if (str_starts_with($element['key'], '#[') === true) {
				$hooks = true;
			} else {
				$first ??= count($others);
			}

			$block[] = $element;
		}

		// leave the template methods alone, that is `ordered_class_elements`' job
		if ($hooks === false) {
			return $elements;
		}

		usort($block, fn (array $a, array $b): int =>
			array_search($a['key'], self::ORDER, true) <=>
			array_search($b['key'], self::ORDER, true));

		array_splice($others, $first ?? $method ?? count($others), 0, $block);

		return $others;
	}

	/**
	 * Writes the members in their new order; the whitespace
	 * in front of each member stays at its position
	 */
	private function write(Tokens $tokens, array $elements, array $sorted): void
	{
		$replace = [];

		foreach ($sorted as $position => $element) {
			$space = $elements[$position]['start'];
			$start = $element['start'];

			if ($tokens[$space]->isWhitespace() === true) {
				$replace[] = clone $tokens[$space];
			}

			if ($tokens[$start]->isWhitespace() === true) {
				$start++;
			}

			for ($index = $start; $index <= $element['end']; $index++) {
				$replace[] = clone $tokens[$index];
			}
		}

		$tokens->overrideRange(
			$elements[0]['start'],
			$elements[array_key_last($elements)]['end'],
			$replace
		);
	}
}
