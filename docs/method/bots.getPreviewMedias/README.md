[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getPreviewMedias

# bots.getPreviewMedias

Fetch main mini app previews, see here for more info

```tl
bots.getPreviewMedias#a2a5594d bot:InputUser = Vector<BotPreviewMedia>;
```

* ID : `#a2a5594d`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getPreviewMedias/](https://tl.liveproto.dev/method/bots.getPreviewMedias/)
* Telegram docs : [core.telegram.org/method/bots.getPreviewMedias](https://core.telegram.org/method/bots.getPreviewMedias)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that owns the Main Mini App |

## Result

`Vector<`[`BotPreviewMedia`](../../type/BotPreviewMedia/README.md)`>`

Constructors that can be returned : [`botPreviewMedia`](../../constructor/botPreviewMedia/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.addPreviewMedia`](../../method/bots.addPreviewMedia/README.md) , [`bots.deletePreviewMedia`](../../method/bots.deletePreviewMedia/README.md) , [`bots.editPreviewMedia`](../../method/bots.editPreviewMedia/README.md) , [`bots.reorderPreviewMedias`](../../method/bots.reorderPreviewMedias/README.md) , [`bots.getPreviewInfo`](../../method/bots.getPreviewInfo/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
