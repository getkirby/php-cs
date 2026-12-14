<?php

namespace Kirby\Demo;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\AfterClass;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\BeforeClass;
use PHPUnit\Framework\Attributes\PostCondition;
use PHPUnit\Framework\Attributes\PreCondition;
use PHPUnit\Framework\TestCase;

class DemoTest extends TestCase
{
	protected array $data = [];

	public static function setUpBeforeClass(): void
	{
	}

	public static function tearDownAfterClass(): void
	{
	}

	protected function setUp(): void
	{
	}

	protected function assertPreConditions(): void
	{
	}

	protected function assertPostConditions(): void
	{
	}

	protected function tearDown(): void
	{
	}

	#[AfterClass]
	public static function afterClass(): void
	{
	}

	#[After]
	protected function after(): void
	{
	}

	#[BeforeClass]
	public static function beforeClass(): void
	{
	}

	#[Before]
	protected function before(): void
	{
	}

	#[PostCondition]
	protected function postCondition(): void
	{
	}

	#[PreCondition]
	protected function preCondition(): void
	{
	}

	public function testDemo(): void
	{
	}
}
