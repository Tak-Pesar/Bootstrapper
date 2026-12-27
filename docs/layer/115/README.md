[Overview](../../README.md) / [Layers](../../layers.md) / Layer 115

# Layer 115

Compared with layer 114

* Date : 2020-07-25
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/638d4d63c5f897b5f6761a9bf0e3ea40519aa016/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 114](../../layer/114/README.md)
* Next : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/115/](https://tl.liveproto.dev/layer/115/)

## Methods `-1`

### Removed 1

```diff
- messages.searchGifs#bf9a776b q:string offset:int = messages.FoundGifs;
```

## Constructors `+1 ~1 -4`

### Added 1

```diff
+ chatInvitePeek#61695cb0 chat:Chat expires:int = ChatInvite;
```

[`chatInvitePeek`](../../constructor/chatInvitePeek/README.md)

### Changed 1

```diff
- inputMediaUploadedDocument#5b38c6c1 flags:# nosound_video:flags.3?true file:InputFile thumb:flags.2?InputFile mime_type:string attributes:Vector<DocumentAttribute> stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
+ inputMediaUploadedDocument#5b38c6c1 flags:# nosound_video:flags.3?true force_file:flags.4?true file:InputFile thumb:flags.2?InputFile mime_type:string attributes:Vector<DocumentAttribute> stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
```

[`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md)

### Removed 4

```diff
- foundGif#162ecc1f url:string thumb_url:string content_url:string content_type:string w:int h:int = FoundGif;
- foundGifCached#9c750409 url:string photo:Photo document:Document = FoundGif;
- inputMediaGifExternal#4843b0fd url:string q:string = InputMedia;
- messages.foundGifs#450a1c0a next_offset:int results:Vector<FoundGif> = messages.FoundGifs;
```

## Types `-2`

### Removed 2

`FoundGif` , `messages.FoundGifs`
