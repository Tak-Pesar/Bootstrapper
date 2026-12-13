# bootstrapper
Composer plugin to set up LiveProto library requirements - runs tasks on install / update and autoload dump

## TL schema compiler

The `.tl` schemas are compiled once into a single binary file instead of one PHP class per constructor / method

`Lexer` → `Parser` → `AST` → `Analyzer` → `Emitter` → `src/Tl/schema.bin`

* **Lexer** : cursor based tokenizer with line / column of every token
* **Parser** : recursive descent parser for constructors , functions , namespaces , generics , vectors , flags , layers and builtin declarations
* **Analyzer** : duplicate names / ids , invalid flag references , unresolved types and malformed declarations , all reported together with their location
* **Emitter** : sorted constructor id index , hashed name indexes , one string pool and a record of field operations per combinator
* **Compiler** : fingerprints the sources with the compiler version , skips the build when nothing changed and writes the file atomically

The compiler only runs on `composer install` / `composer update` / `composer dump-autoload` , never per request

## Runtime

```php
use Tak\Liveproto\Tl\Schema;

$peer = Schema::create('inputPeerUser',['user_id'=>777000,'access_hash'=>0]);

$request = Schema::method('messages.sendMessage')->create(['peer'=>$peer,'message'=>'Hello','random_id'=>random_int(0,PHP_INT_MAX)]);

$bytes = $request->read();

$descriptor = Schema::id(0xdde8a54c);

echo $descriptor->name; // inputPeerUser
```

Every object is a `Tak\Liveproto\Tl\TLObject` , encoded by `Encoder` and decoded by `Decoder` from the compiled metadata

## Generated classes

The old class generator is still here as a bridge

* LiveProto versions without `"extra" : {"tl" : "schema"}` in their `composer.json` get the generated classes exactly like before
* `TLMODE=classes composer dump-autoload` forces the generated classes for a schema aware LiveProto

## Tests & Benchmarks

```bash
php tests/run.php
php tests/run.php compatibility
php benchmarks/run.php
php benchmarks/scale.php classes > classes.json
php benchmarks/scale.php schema > schema.json
php benchmarks/scale.php compare classes.json schema.json
```

Set `TLAUTOLOAD=/path/to/vendor/autoload.php` when the package is not installed inside a `vendor` directory
