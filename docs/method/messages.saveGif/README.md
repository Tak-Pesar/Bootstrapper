[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / saveGif

# messages.saveGif

Add GIF to saved gifs list

```tl
messages.saveGif#327a30cb id:InputDocument unsave:Bool = Bool;
```

* ID : `#327a30cb`
* Schema : API , Layer 233
* Added : [Layer 44](../../layer/44/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.saveGif/](https://tl.liveproto.dev/method/messages.saveGif/)
* Telegram docs : [core.telegram.org/method/messages.saveGif](https://core.telegram.org/method/messages.saveGif)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputDocument`](../../type/InputDocument/README.md) | Required | GIF to save |
| `unsave` | [`Bool`](../../type/Bool/README.md) | Required | Whether to remove GIF from saved gifs list |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GIF_ID_INVALID` | The provided GIF ID is invalid |

## Related

[`messages.getSavedGifs`](../../method/messages.getSavedGifs/README.md)

## Layer history

* [Layer 44](../../layer/44/README.md) : Added
