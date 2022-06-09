# splo.me

A personal URL shortener.

The original version of the [splo.me](http://splo.me/) shortener used Shaun Inman’s [Lessn](https://github.com/shauninman/Lessn) and relied on a MySQL database. When that particular configuration suddenly stopped working and I couldn’t figure out how to fix things, I decided to convert the whole shebang to [Kirby](https://getkirby.com/).

Boom.

## Changes

+ Migrated data from MySQL export to Kirby
+ Tested all links for staleness and bitrot
+ Updated functioning links and saved them in the [Internet Archive](http://archive.org/web/)
+ Replaced dead links with Internet Archive versions

## To Do

+ Web frontend for creating and editing links
+ Functionality to create custom short links
+ Migrate site to Kirby 3
