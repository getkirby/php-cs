<?php

namespace Kirby\Demo;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
	protected int $count = 0;

	public function __get(string $name): mixed
	{
		return null;
	}

	public function assertDemo(): void
	{
	}

	protected function createApp(): void
	{
	}

	/**
	 * Destroys the app
	 */
	#[Before]
	final protected function setUpApp(): void
	{
	}

	#[Before]
	final protected function setUpI18n(): void
	{
	} // keeps its comment

	protected static function tmp(): string
	{
		return '/tmp';
	}

	#[After]
	final protected function tearDownApp(): void
	{
	}
}
