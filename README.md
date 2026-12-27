# bootstrapper
Composer plugin to set up LiveProto library requirements - runs tasks on install / update and autoload dump

## TL schema compiler

The `.tl` schemas are compiled once into a single binary file

`Lexer` → `Parser` → `AST` → `Analyzer` → `Emitter` → `src/Tl/schema.bin`

* **Lexer** : cursor based tokenizer with line / column of every token
* **Parser** : recursive descent parser for constructors , functions , namespaces , generics , vectors , flags , layers and builtin declarations
* **AST** : `Document` , `Declaration` , `Parameter` and `Type` keep the raw text and the location of what they were read from , `format()` prints each of them back as one normalized line
* **Analyzer** : duplicate names / ids , invalid flag references , unresolved types and malformed declarations , all reported together with their location
* **Emitter** : sorted constructor id index , hashed name indexes , one string pool , one table of shared field operations and a record per combinator
* **Compiler** : fingerprints the sources with the compiler version , skips the build when nothing changed and the existing file is intact , writes the file atomically

The compiler only runs on `composer install` / `composer update` / `composer dump-autoload` , never per request

A missing or damaged `schema.bin` is compiled again the first time the schema is loaded

### Rules

* A syntax error stops the build with the file , line , column and the line itself
* Semantic problems are collected and reported together , nothing is written when there is one
* The id of a declaration without `#id` is computed like Telegram does , `Analyzer::crc()`
* Two quirks of the early official schemas are accepted and listed in `Program::$notices` : `query:!X` without `{X:Type}` and a bare type written in another case than its constructor , `vector<futureSalt>` for `future_salt`
* The same sources always compile to the same bytes , the body does not depend on spaces , comments or line endings

### Command line

Needs `composer install` once , for the autoloader

```bash
php bin/tl.php check
php bin/tl.php check path/api.tl path/mtproto.tl path/secret.tl
php bin/tl.php build
php bin/tl.php build --output=schema.bin path/api.tl
php bin/tl.php format path/api.tl
```

* **check** : runs the whole compiler in memory and prints the layer , the counts and the notices of every source , exits with `1` and the problems when a source is invalid
* **build** : writes the compiled schema , `src/Tl/schema.bin` by default
* **format** : prints every declaration as one normalized line

### Compiled file

| Part | Content |
| :--- | :--- |
| Header , 80 bytes | `LPTL` , version , crc32 of the body , size , sha256 fingerprint of the sources , 4 counts and 4 offsets |
| Strings | every name and type text once , sorted , prefixed with its length |
| Fields | name , type text , flags slot , flag bit and the operation code , shared by every combinator that has the same field |
| Records | id , kind , layer , name , predicate , type , result code and the offsets of the fields |
| Sources | name and layer of every `.tl` file |
| Ids | constructor id and record offset , sorted by id |
| Names | crc32 of the lowercase name and record offset , sorted , one index for methods and one for constructors |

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

## TL documentation

[tl.liveproto.dev](https://tl.liveproto.dev) and the Markdown pages of [`docs`](docs/README.md) are generated from the `.tl` schemas by `Tak\Liveproto\Tl\DocBuilder` , nothing in `docs/` is written by hand except `docs/site`

`Catalog` → `Pages` + `Markdown` → `Site` → `Output` → `docs/`

* **Catalog** : every declaration of `api.tl` , `mtproto.tl` and `secret.tl` with its namespace , its type family , its cross references and its related definitions
* **Pages** : one page per method , constructor , type , namespace and layer , the listings , the core types and the comparison of any two layers
* **Markdown** : the same definitions as `README.md` files that GitHub renders , [`methods.md`](docs/methods.md) , [`types.md`](docs/types.md) , [`constructors.md`](docs/constructors.md) , [`layers.md`](docs/layers.md) and one file beside every page
* **Search** : `search/index.json` for the search of the website , `layers/changes.json` for the comparison and a `.json` copy of every schema beside the original `.tl` file
* **History** : `schemas/changelog.json` of the layer archive , the changelog pages are left out while that file does not exist
* **Descriptions** : the texts , the errors and who can use a method ( accounts , bots or both ) , read from the Telegram documentation and cached in `docs/site/data/descriptions.json`
* **Output** : writes a file only when its content changed , writes atomically and removes only the files that a previous build listed in `docs/manifest.json`

```bash
composer install
php docs/render.php
php docs/render.php --check
php docs/render.php --output=/tmp/site --base=/
php docs/fetch.php
php docs/fetch.php --all
```

`render.php` needs no network , the same sources always give the same files and the same digest , and it exits with a non zero code when anything fails or when `--check` finds a difference

`fetch.php` is the only part that reads `core.telegram.org` , it asks for the definitions that have no description or no availability yet , once per layer , or for all of them with `--all`

The name , the addresses , the fonts , the styles and the scripts of the website are listed in `docs/site/config.php` , the icons are the `.svg` files of `docs/site/icons` and the English / Persian texts are in `docs/site/locales`

## Memory

* A descriptor is read from the file the first time it is used and its fields are shared with every other descriptor that has the same field
* `type` , `predicate` , `layer` , `params` and `order` are read from the file on demand and take no memory
* `Schema::sweep()` drops the descriptors that were not used since the previous sweep , objects that still hold a descriptor keep working

```php
Schema::sweep();

echo Schema::loaded();
```

## Layer archive

Every layer of the Telegram API schema from layer 1 is preserved in [`schemas`](schemas/README.md) with its source , commit and checksums , as the original TL files of Telegram Desktop and TDLib or , for the 30 layers they do not hold , as the JSON schema that Telegram Android ships , and [`schemas/CHANGELOG.md`](schemas/CHANGELOG.md) lists what changed from each layer to the next

`.github/workflows/layers.yml` checks Telegram Desktop and TDLib every 6 hours , takes a new layer from whichever of them has it first , validates it with the compiler and the tests , then commits , tags and releases it

```bash
composer install
php tools/run.php status
php tools/run.php sync
php tools/run.php verify
```

## Tests

```bash
composer install
php tests/run.php
php tests/run.php compiler
composer install --working-dir=tests
php tests/run.php
```

`composer install` gives the autoloader and the released LiveProto , a test that needs something that is not installed is skipped

`composer install --working-dir=tests` installs the main branch of LiveProto next to this working copy , `tests/run.php` uses it when it exists

Set `TLAUTOLOAD=/path/to/vendor/autoload.php` to use another autoloader
