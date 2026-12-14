<?php

namespace Kirby;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
	protected int $handlers = 0;

	#[Before]
	final protected function setUpApp(): void
	{
		App::destroy();
	}

	#[After]
	final protected function tearDownApp(): void
	{
		App::destroy();
	}

	public function assertError(): void
	{
	}

	protected static function tmp(): string
	{
		return '/tmp';
	}
}
