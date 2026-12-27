[Overview](../../README.md) / [Methods](../../methods.md) / [ephemeral](../../methods.md#ephemeral) / getWelcomeMessages

# ephemeral.getWelcomeMessages

```tl
ephemeral.getWelcomeMessages#db9ac18d peer:InputPeer hash:long = ephemeral.WelcomeMessages;
```

* ID : `#db9ac18d`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/method/ephemeral.getWelcomeMessages/](https://tl.liveproto.dev/method/ephemeral.getWelcomeMessages/)
* Telegram docs : [core.telegram.org/method/ephemeral.getWelcomeMessages](https://core.telegram.org/method/ephemeral.getWelcomeMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `hash` | `long` | Required |  |

## Result

[`ephemeral.WelcomeMessages`](../../type/ephemeral.WelcomeMessages/README.md)

Constructors that can be returned : [`ephemeral.welcomeMessagesNotModified`](../../constructor/ephemeral.welcomeMessagesNotModified/README.md) , [`ephemeral.welcomeMessages`](../../constructor/ephemeral.welcomeMessages/README.md)

## Related

[`ephemeral.deleteWelcomeMessage`](../../method/ephemeral.deleteWelcomeMessage/README.md) , [`ephemeral.deleteAllWelcomeMessages`](../../method/ephemeral.deleteAllWelcomeMessages/README.md) , [`ephemeral.deleteMessage`](../../method/ephemeral.deleteMessage/README.md) , [`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.reportMessage`](../../method/ephemeral.reportMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
