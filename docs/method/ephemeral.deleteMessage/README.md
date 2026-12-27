[Overview](../../README.md) / [Methods](../../methods.md) / [ephemeral](../../methods.md#ephemeral) / deleteMessage

# ephemeral.deleteMessage

```tl
ephemeral.deleteMessage#92f6e797 flags:# peer:flags.0?InputPeer receiver_id:InputUser id:int = Bool;
```

* ID : `#92f6e797`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/ephemeral.deleteMessage/](https://tl.liveproto.dev/method/ephemeral.deleteMessage/)
* Telegram docs : [core.telegram.org/method/ephemeral.deleteMessage](https://core.telegram.org/method/ephemeral.deleteMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` |  |
| `receiver_id` | [`InputUser`](../../type/InputUser/README.md) | Required |  |
| `id` | `int` | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`ephemeral.deleteWelcomeMessage`](../../method/ephemeral.deleteWelcomeMessage/README.md) , [`ephemeral.deleteAllWelcomeMessages`](../../method/ephemeral.deleteAllWelcomeMessages/README.md) , [`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.reportMessage`](../../method/ephemeral.reportMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`ephemeral.getWelcomeMessages`](../../method/ephemeral.getWelcomeMessages/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 228](../../layer/228/README.md) : Added
