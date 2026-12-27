[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / deletePreviewMedia

# bots.deletePreviewMedia

Delete a main mini app preview, see here for more info

```tl
bots.deletePreviewMedia#2d0135b3 bot:InputUser lang_code:string media:Vector<InputMedia> = Bool;
```

* ID : `#2d0135b3`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.deletePreviewMedia/](https://tl.liveproto.dev/method/bots.deletePreviewMedia/)
* Telegram docs : [core.telegram.org/method/bots.deletePreviewMedia](https://core.telegram.org/method/bots.deletePreviewMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that owns the Main Mini App |
| `lang_code` | `string` | Required | ISO 639-1 language code, indicating the localization of the preview to delete |
| `media` | `Vector<`[`InputMedia`](../../type/InputMedia/README.md)`>` | Required | The photo/video preview to delete, previously fetched as specified here |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.addPreviewMedia`](../../method/bots.addPreviewMedia/README.md) , [`bots.editPreviewMedia`](../../method/bots.editPreviewMedia/README.md) , [`bots.getPreviewMedias`](../../method/bots.getPreviewMedias/README.md) , [`bots.reorderPreviewMedias`](../../method/bots.reorderPreviewMedias/README.md) , [`bots.getPreviewInfo`](../../method/bots.getPreviewInfo/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
