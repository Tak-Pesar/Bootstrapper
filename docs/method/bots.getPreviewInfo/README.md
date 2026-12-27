[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getPreviewInfo

# bots.getPreviewInfo

Bot owners only, fetch main mini app preview information, see here for more info

```tl
bots.getPreviewInfo#423ab3ad bot:InputUser lang_code:string = bots.PreviewInfo;
```

* ID : `#423ab3ad`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getPreviewInfo/](https://tl.liveproto.dev/method/bots.getPreviewInfo/)
* Telegram docs : [core.telegram.org/method/bots.getPreviewInfo](https://core.telegram.org/method/bots.getPreviewInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that owns the Main Mini App |
| `lang_code` | `string` | Required | Fetch previews for the specified ISO 639-1 language code |

## Result

[`bots.PreviewInfo`](../../type/bots.PreviewInfo/README.md)

Constructors that can be returned : [`bots.previewInfo`](../../constructor/bots.previewInfo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getPreviewMedias`](../../method/bots.getPreviewMedias/README.md) , [`bots.addPreviewMedia`](../../method/bots.addPreviewMedia/README.md) , [`bots.deletePreviewMedia`](../../method/bots.deletePreviewMedia/README.md) , [`bots.editPreviewMedia`](../../method/bots.editPreviewMedia/README.md) , [`bots.reorderPreviewMedias`](../../method/bots.reorderPreviewMedias/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
