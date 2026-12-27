[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / suggestShortName

# stickers.suggestShortName

Suggests a short name for a given stickerpack name

```tl
stickers.suggestShortName#4dafc503 title:string = stickers.SuggestedShortName;
```

* ID : `#4dafc503`
* Schema : API , Layer 233
* Added : [Layer 130](../../layer/130/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.suggestShortName/](https://tl.liveproto.dev/method/stickers.suggestShortName/)
* Telegram docs : [core.telegram.org/method/stickers.suggestShortName](https://core.telegram.org/method/stickers.suggestShortName)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Sticker pack name |

## Result

[`stickers.SuggestedShortName`](../../type/stickers.SuggestedShortName/README.md)

Constructors that can be returned : [`stickers.suggestedShortName`](../../constructor/stickers.suggestedShortName/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TITLE_INVALID` | The specified stickerpack title is invalid |

## Related

[`stickers.checkShortName`](../../method/stickers.checkShortName/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Added
