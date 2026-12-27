[Overview](../../README.md) / [Methods](../../methods.md) / [ephemeral](../../methods.md#ephemeral) / getCallbackAnswer

# ephemeral.getCallbackAnswer

```tl
ephemeral.getCallbackAnswer#3fa464c8 flags:# peer:InputPeer id:int data:flags.1?bytes = messages.BotCallbackAnswer;
```

* ID : `#3fa464c8`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/ephemeral.getCallbackAnswer/](https://tl.liveproto.dev/method/ephemeral.getCallbackAnswer/)
* Telegram docs : [core.telegram.org/method/ephemeral.getCallbackAnswer](https://core.telegram.org/method/ephemeral.getCallbackAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `id` | `int` | Required |  |
| `data` | `bytes` | Optional `flags.1` |  |

## Result

[`messages.BotCallbackAnswer`](../../type/messages.BotCallbackAnswer/README.md)

Constructors that can be returned : [`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
