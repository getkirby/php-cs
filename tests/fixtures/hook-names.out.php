<?php

namespace Kirby\Demo;

use App\Attributes\Before;
use PHPUnit\Framework\Attributes;
use PHPUnit\Framework\Attributes\After as AfterTest;
use PHPUnit\Framework\TestCase;

class DemoTest extends TestCase
{
	#[\PHPUnit\Framework\Attributes\Before]
	protected function qualified(): void
	{
	}

	#[Attributes\Group('slow')]
	#[Attributes\Before]
	protected function blocks(): void
	{
	}

	protected function setUp(): void
	{
	}

	#[Attributes\After]
	protected function tearDown(): void
	{
	}

	#[Attributes\After]
	protected function namespaced(): void
	{
	}

	#[AfterTest]
	protected function aliased(): void
	{
	}

	#[Attributes\Group('slow'), Attributes\After]
	protected function grouped(): void
	{
	}

	#[Before]
	public function foreign(): void
	{
	}
}
