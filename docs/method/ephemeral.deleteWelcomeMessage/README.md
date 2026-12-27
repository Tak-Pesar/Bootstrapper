[Overview](../../README.md) / [Methods](../../methods.md) / [ephemeral](../../methods.md#ephemeral) / deleteWelcomeMessage

# ephemeral.deleteWelcomeMessage

```tl
ephemeral.deleteWelcomeMessage#e882a9e1 peer:InputPeer id:int = Bool;
```

* ID : `#e882a9e1`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/method/ephemeral.deleteWelcomeMessage/](https://tl.liveproto.dev/method/ephemeral.deleteWelcomeMessage/)
* Telegram docs : [core.telegram.org/method/ephemeral.deleteWelcomeMessage](https://core.telegram.org/method/ephemeral.deleteWelcomeMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `id` | `int` | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`ephemeral.deleteAllWelcomeMessages`](../../method/ephemeral.deleteAllWelcomeMessages/README.md) , [`ephemeral.getWelcomeMessages`](../../method/ephemeral.getWelcomeMessages/README.md) , [`ephemeral.deleteMessage`](../../method/ephemeral.deleteMessage/README.md) , [`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.reportMessage`](../../method/ephemeral.reportMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
