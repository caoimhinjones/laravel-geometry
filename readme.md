# Laravel Geometry

Based on SPINEN's Laravel Geometry (geoPHP Wrapper).

## Install

Install Geometry:

```bash
    $ composer require caoimhinjones/laravel-geometry
```

The package uses the auto registration feature.

***

## Using the package

The Geometry Class exposes parseType methods where "Type" is StudlyCase of the geometry type that geoPHP supports. Here is a full list...

* parseEwkb($geometry)
* parseEwkt($geometry)
* parseGeoHash($geometry)
* parseGeoJson($geometry)
* parseGeoRss($geometry)
* parseGoogleGeocode($geometry)
* parseGpx($geometry)
* parseJson($geometry)
* parseKml($geometry)
* parseWkb($geometry)
* parseWkt($geometry)

The geometries are wrapped in a `Caoimhinjones\Geometry\Geometries` namespace with a little sugar to be able to do

* toEwkb()
* toEwkt()
* toGeoHash()
* toGeoJson()
* toGeoRss()
* toGoogleGeocode()
* toGpx()
* toJson()
* toKml()
* toWkb()
* toWkt()

In addition to the above export methods, we have added a ```toArray``` that gives an array from the toJson method.  For convenience, we have exposed all of the properties of the geometry through a getter, so you have direct access to the property without having ask for the keys in the array.

***

## Area of the polygon
 
We are estimating the area in meters squared & acres.  We expect the estimation to be within 1%, so it is not very accurate.  We essentially refactored a js method that Mapbox has in their [geojson-area package](https://github.com/mapbox/geojson-area/blob/v0.2.1/index.js#L55) .  You get the area by calling the ```getAcres``` or ```getSquareMeters```.  There is a shortcut to them as properties, so you can read the "acres" or "square_meters" property.

***

## Example

```php
// Area of Polygon
$points = [[1,1], [2,2], [3,2], [3,4]];

$geoJson = '{"type":"Polygon", "coordinates":[' . json_encode($points) . ']}';

$geo = new geoPHP();
$mapper = new Caoimhinjones\Geometry\Support\TypeMapper();
$geometry = new Caoimhinjones\Geometry\Geometry($geo, $mapper);

$collection = $geometry->parseGeoJson($geoJson); // see above for more parse options

$squareMeters = $collection->getSquareMeters();
$acres = $collection->getAcres();
```
