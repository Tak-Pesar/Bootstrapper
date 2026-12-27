[Overview](../../README.md) / [Constructors](../../constructors.md) / [bots](../../constructors.md#bots) / previewInfo

# bots.previewInfo

Contains info about Main Mini App previews, see here for more info

```tl
bots.previewInfo#ca71d64 media:Vector<BotPreviewMedia> lang_codes:Vector<string> = bots.PreviewInfo;
```

* ID : `#0ca71d64`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/bots.previewInfo/](https://tl.liveproto.dev/constructor/bots.previewInfo/)
* Telegram docs : [core.telegram.org/constructor/bots.previewInfo](https://core.telegram.org/constructor/bots.previewInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `media` | `Vector<`[`BotPreviewMedia`](../../type/BotPreviewMedia/README.md)`>` | Required | All preview medias for the language code passed to [bots.getPreviewInfo](../../method/bots.getPreviewInfo/README.md) |
| `lang_codes` | `Vector<string>` | Required | All available language codes for which preview medias were uploaded (regardless of the language code passed to [bots.getPreviewInfo](../../method/bots.getPreviewInfo/README.md)) |

## Type

[`bots.PreviewInfo`](../../type/bots.PreviewInfo/README.md)

## Related

[`bots.botInfo`](../../constructor/bots.botInfo/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
