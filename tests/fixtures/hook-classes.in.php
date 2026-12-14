<?php

namespace Kirby\Demo;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\Before;

trait DemoHooks
{
	public function helper(): void
	{
	}

	#[After]
	protected function tearDownDemo(): void
	{
	}

	#[Before]
	protected function setUpDemo(): void
	{
	}
}

class DemoTest extends TestCase
{
	use DemoHooks;

	protected function tearDown(): void
	{
	}

	protected function setUp(): void
	{
	}
}
