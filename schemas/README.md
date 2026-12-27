# TL Layer Archive

Every layer of the Telegram API schema from layer 1 , kept exactly as an official Telegram repository holds it

* [`layers/{layer}`](layers) : the original schema files of a layer and a `metadata.json` that names the repository , branch , commit , date , raw url , git blob and sha256 of each file
* [`layers/{layer}/revisions/{number}`](layers) : the files of a layer that Telegram changed after it was archived , the first snapshot is never touched
* [`references/{layer}`](references) : the JSON schema of the layers next to a layer that is only archived as JSON , kept to compare like with like
* [`index.json`](index.json) : every snapshot and reference with its format and checksums , and the list of layers that have no official source
* [`changelog.json`](changelog.json) : the declarations each layer added , removed and changed compared with the archived layer before it
* [`CHANGELOG.md`](CHANGELOG.md) : the same changelog as a document

## Sources

| Source | Branch | Files | Layers |
|---|---|---|---|
| [telegramdesktop/tdesktop](https://github.com/telegramdesktop/tdesktop) | `dev` | `scheme.tl` until layer 104 , then `api.tl` and `mtproto.tl` | 14 and newer |
| [tdlib/td](https://github.com/tdlib/td) | `master` | `telegram_api.tl` and `mtproto_api.tl` | the layers Telegram Desktop skipped and every layer it does not have yet |
| [DrKLO/Telegram](https://github.com/DrKLO/Telegram) | `master` | `TMessagesProj_AppTests/tlscheme/{layer}.json` | the layers no TL file exists for : 1 - 13 , 16 , 17 , 21 , 23 , 24 , 26 , 30 , 35 , 39 , 60 , 63 , 64 , 69 , 94 , 141 , 153 , 157 |

* The snapshot of a layer is the last state of the schema while the source declared that layer , `evidence` in the metadata shows where the layer number was read
* Both sources are read on every run , a layer that TDLib publishes first is archived from TDLib at once
* When Telegram Desktop reaches that layer its files are stored as the next revision and they replace the files of TDLib everywhere , the snapshot of TDLib stays in the archive
* Layers that no official repository holds are never invented , they stay in the `missing` list

## JSON layers

Telegram Android ships the JSON schema of every layer for its tests , a layer that neither Telegram Desktop nor TDLib has is archived from there as `{layer}.json` , its metadata says `"format": "json"`

* The file is stored unchanged , the tools read it as TL declarations only in memory and no TL file is written for it
* It is a later rendering of the layer , not the file a client shipped then : it has no MTProto and no secret chat declarations , some optional `true` flags in it were added by later layers , and a handful of ids differ from the TL files of the neighbouring layers
* That is why a JSON layer is never compared with a TL file , the changelog compares it with the JSON schema of the layer before it , and the next layer with its own JSON schema from `references`
* The date of a JSON layer is unknown , the date in its metadata is the day Telegram Android committed the file
* A JSON layer is stored once , it is never installed to `src/Tl/api.tl` , and a layer is only taken from there after Telegram Desktop and TDLib have both moved past it
* `scheme.tl` of the old layers holds the MTProto and the API declarations together , the changelog compares all the files of a layer so nothing looks removed when the file was split

## Rules

* A snapshot is immutable , `php tools/run.php verify` fails when an archived file was edited , removed or does not match its checksums
* Every file must be read by the parser of the compiler before it is archived or installed
* `src/Tl/api.tl` is only replaced by the latest archived layer when it passes the whole compiler
* A layer of Telegram Desktop is installed as it is , a layer of TDLib is installed as its API declarations after the core types that are already in `src/Tl/api.tl` , because TDLib keeps its own declarations at the top of the file

## Commands

```bash
composer install
php tools/run.php status
php tools/run.php sync
php tools/run.php verify
php tools/run.php apply
php tools/run.php changelog
php tools/run.php plan
php tools/run.php notes V2.0.0 HEAD
```

* **status** : the archived layers , the missing layers and the installed layer
* **sync** : reads the history of the sources and archives new layers and new revisions , nothing else is written , Telegram Android is only read while a layer or a reference is missing
* **verify** : checksums , git blobs , layer numbers , parser , index and changelog of the whole archive
* **apply** : validates the latest layer with the compiler and writes it to `src/Tl/api.tl`
* **changelog** : writes `changelog.json` and `CHANGELOG.md` again from the archive
* **plan** : the version of the next release , the patch number of the latest version tag plus one
* **notes** : the release notes between two git references

## Automation

`.github/workflows/layers.yml` runs every 6 hours and on demand : `sync` , `changelog` , `verify` , `apply` , the schema check , the tests and the documentation build , then one commit , one version tag and one release

Nothing is pushed when a step fails , and a run that finds nothing new changes nothing
