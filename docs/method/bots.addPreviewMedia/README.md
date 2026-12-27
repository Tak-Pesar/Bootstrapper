[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / addPreviewMedia

# bots.addPreviewMedia

Add a main mini app preview, see here for more info

```tl
bots.addPreviewMedia#17aeb75a bot:InputUser lang_code:string media:InputMedia = BotPreviewMedia;
```

* ID : `#17aeb75a`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.addPreviewMedia/](https://tl.liveproto.dev/method/bots.addPreviewMedia/)
* Telegram docs : [core.telegram.org/method/bots.addPreviewMedia](https://core.telegram.org/method/bots.addPreviewMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that owns the Main Mini App |
| `lang_code` | `string` | Required | ISO 639-1 language code, indicating the localization of the preview to add |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | The photo/video preview, uploaded using [messages.uploadMedia](../../method/messages.uploadMedia/README.md) |

## Result

[`BotPreviewMedia`](../../type/BotPreviewMedia/README.md)

Constructors that can be returned : [`botPreviewMedia`](../../constructor/botPreviewMedia/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.deletePreviewMedia`](../../method/bots.deletePreviewMedia/README.md) , [`bots.editPreviewMedia`](../../method/bots.editPreviewMedia/README.md) , [`bots.getPreviewMedias`](../../method/bots.getPreviewMedias/README.md) , [`bots.reorderPreviewMedias`](../../method/bots.reorderPreviewMedias/README.md) , [`bots.getPreviewInfo`](../../method/bots.getPreviewInfo/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
