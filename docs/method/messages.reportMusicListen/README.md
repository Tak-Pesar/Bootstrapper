[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reportMusicListen

# messages.reportMusicListen

Report the listening duration of a music track (audio document without the voice flag), see here for more info on the full flow

```tl
messages.reportMusicListen#ddbcd819 id:InputDocument listened_duration:int = Bool;
```

* ID : `#ddbcd819`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reportMusicListen/](https://tl.liveproto.dev/method/messages.reportMusicListen/)
* Telegram docs : [core.telegram.org/method/messages.reportMusicListen](https://core.telegram.org/method/messages.reportMusicListen)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputDocument`](../../type/InputDocument/README.md) | Required | The [InputDocument](../../type/InputDocument/README.md) of the listened song |
| `listened_duration` | `int` | Required | Accumulated playing time in whole seconds |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
