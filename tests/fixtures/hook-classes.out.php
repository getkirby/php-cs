<?php

namespace Kirby\Demo;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\Before;

trait DemoHooks
{
	#[Before]
	protected function setUpDemo(): void
	{
	}

	#[After]
	protected function tearDownDemo(): void
	{
	}

	public function helper(): void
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
