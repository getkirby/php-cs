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

	#[BeforeClass]
	public static function beforeClass(): void
	{
	}

	public static function setUpBeforeClass(): void
	{
	}

	public static function tearDownAfterClass(): void
	{
	}

	#[AfterClass]
	public static function afterClass(): void
	{
	}

	#[Before]
	protected function before(): void
	{
	}

	protected function setUp(): void
	{
	}

	#[PreCondition]
	protected function preCondition(): void
	{
	}

	protected function assertPreConditions(): void
	{
	}

	protected function assertPostConditions(): void
	{
	}

	#[PostCondition]
	protected function postCondition(): void
	{
	}

	protected function tearDown(): void
	{
	}

	#[After]
	protected function after(): void
	{
	}

	public function testDemo(): void
	{
	}
}
