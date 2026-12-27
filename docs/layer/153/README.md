[Overview](../../README.md) / [Layers](../../layers.md) / Layer 153

# Layer 153

Compared with layer 152

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/153.json)
* Files : `153.json`
* Previous : [Layer 152](../../layer/152/README.md)
* Next : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/153/](https://tl.liveproto.dev/layer/153/)

Layer 153 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+3 ~2`

### Added 3

```diff
+ stickers.changeSticker#f5537ebc flags:# sticker:InputDocument emoji:flags.0?string mask_coords:flags.1?MaskCoords keywords:flags.2?string = messages.StickerSet;
+ stickers.deleteStickerSet#87704394 stickerset:InputStickerSet = Bool;
+ stickers.renameStickerSet#124b1c00 stickerset:InputStickerSet title:string = messages.StickerSet;
```

[`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md)

### Changed 2

```diff
- help.getAppConfig#98914110 = JSONValue;
+ help.getAppConfig#61e3f854 hash:int = help.AppConfig;
- stickers.setStickerSetThumb#9a364e30 stickerset:InputStickerSet thumb:InputDocument = messages.StickerSet;
+ stickers.setStickerSetThumb#a76a5392 flags:# stickerset:InputStickerSet thumb:flags.0?InputDocument thumb_document_id:flags.1?long = messages.StickerSet;
```

[`help.getAppConfig`](../../method/help.getAppConfig/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

## Constructors `+2 ~1`

### Added 2

```diff
+ help.appConfig#dd18782e hash:int config:JSONValue = help.AppConfig;
+ help.appConfigNotModified#7cde641d = help.AppConfig;
```

[`help.appConfig`](../../constructor/help.appConfig/README.md) , [`help.appConfigNotModified`](../../constructor/help.appConfigNotModified/README.md)

### Changed 1

```diff
- inputStickerSetItem#ffa0a496 flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords = InputStickerSetItem;
+ inputStickerSetItem#32da9e9c flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords keywords:flags.1?string = InputStickerSetItem;
```

[`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md)

## Types `+1`

### Added 1

[`help.AppConfig`](../../type/help.AppConfig/README.md)
