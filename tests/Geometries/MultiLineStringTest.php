<?php

namespace Caoimhinjones\Geometry\Geometries;

use Caoimhinjones\Geometry\Support\TypeMapper;
use Caoimhinjones\Geometry\TestCase;
use Geometry as GlobalGeometry;
use Mockery;

class MultiLineStringTest extends TestCase
{
    /**
     * @var MultiLineString
     */
    protected $geometry;

    /**
     * @var Mockery\Mock
     */
    protected $geometry_mock;

    /**
     * @var Mockery\Mock
     */
    protected $mapper_mock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpMocks();

        $this->geometry = new MultiLineString($this->geometry_mock, $this->mapper_mock);
    }

    private function setUpMocks()
    {
        $this->geometry_mock = Mockery::mock(GlobalGeometry::class);

        $this->mapper_mock = Mockery::mock(TypeMapper::class);
    }

    /**
     * @test
     *
     * @group unit
     */
    public function it_can_be_constructed()
    {
        $this->assertInstanceOf(MultiLineString::class, $this->geometry);
    }
}
