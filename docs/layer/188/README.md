[Overview](../../README.md) / [Layers](../../layers.md) / Layer 188

# Layer 188

Compared with layer 187

* Date : 2024-09-19
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a2fad84dae64716bb812d5826b89f43722218c1d/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 187](../../layer/187/README.md)
* Next : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/188/](https://tl.liveproto.dev/layer/188/)

## Methods `~1`

### Changed 1

```diff
- channels.clickSponsoredMessage#18afbc93 channel:InputChannel random_id:bytes = Bool;
+ channels.clickSponsoredMessage#1445d75 flags:# media:flags.0?true fullscreen:flags.1?true channel:InputChannel random_id:bytes = Bool;
```

## Constructors `+1 ~2`

### Added 1

```diff
+ keyboardButtonCopy#75d2698e text:string copy_text:string = KeyboardButton;
```

### Changed 2

```diff
- documentAttributeVideo#17399fad flags:# round_message:flags.0?true supports_streaming:flags.1?true nosound:flags.3?true duration:double w:int h:int preload_prefix_size:flags.2?int video_start_ts:flags.4?double = DocumentAttribute;
+ documentAttributeVideo#43c57c48 flags:# round_message:flags.0?true supports_streaming:flags.1?true nosound:flags.3?true duration:double w:int h:int preload_prefix_size:flags.2?int video_start_ts:flags.4?double video_codec:flags.5?string = DocumentAttribute;
- messageMediaDocument#4cf4d72d flags:# nopremium:flags.3?true spoiler:flags.4?true video:flags.6?true round:flags.7?true voice:flags.8?true document:flags.0?Document alt_document:flags.5?Document ttl_seconds:flags.2?int = MessageMedia;
+ messageMediaDocument#dd570bd5 flags:# nopremium:flags.3?true spoiler:flags.4?true video:flags.6?true round:flags.7?true voice:flags.8?true document:flags.0?Document alt_documents:flags.5?Vector<Document> ttl_seconds:flags.2?int = MessageMedia;
```

[`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md)
