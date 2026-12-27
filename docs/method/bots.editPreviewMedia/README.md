[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / editPreviewMedia

# bots.editPreviewMedia

Edit a main mini app preview, see here for more info

```tl
bots.editPreviewMedia#8525606f bot:InputUser lang_code:string media:InputMedia new_media:InputMedia = BotPreviewMedia;
```

* ID : `#8525606f`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.editPreviewMedia/](https://tl.liveproto.dev/method/bots.editPreviewMedia/)
* Telegram docs : [core.telegram.org/method/bots.editPreviewMedia](https://core.telegram.org/method/bots.editPreviewMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that owns the Main Mini App |
| `lang_code` | `string` | Required | ISO 639-1 language code, indicating the localization of the preview to edit |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | The photo/video preview to replace, previously fetched as specified here |
| `new_media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | The new photo/video preview, uploaded using [messages.uploadMedia](../../method/messages.uploadMedia/README.md) |

## Result

[`BotPreviewMedia`](../../type/BotPreviewMedia/README.md)

Constructors that can be returned : [`botPreviewMedia`](../../constructor/botPreviewMedia/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.addPreviewMedia`](../../method/bots.addPreviewMedia/README.md) , [`bots.deletePreviewMedia`](../../method/bots.deletePreviewMedia/README.md) , [`bots.getPreviewMedias`](../../method/bots.getPreviewMedias/README.md) , [`bots.reorderPreviewMedias`](../../method/bots.reorderPreviewMedias/README.md) , [`bots.getPreviewInfo`](../../method/bots.getPreviewInfo/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
