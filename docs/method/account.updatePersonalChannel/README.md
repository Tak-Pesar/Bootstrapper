[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updatePersonalChannel

# account.updatePersonalChannel

Associate (or remove) a personal channel , that will be listed on our personal profile page

```tl
account.updatePersonalChannel#d94305e0 channel:InputChannel = Bool;
```

* ID : `#d94305e0`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updatePersonalChannel/](https://tl.liveproto.dev/method/account.updatePersonalChannel/)
* Telegram docs : [core.telegram.org/method/account.updatePersonalChannel](https://core.telegram.org/method/account.updatePersonalChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel, pass [inputChannelEmpty](../../constructor/inputChannelEmpty/README.md) to remove it |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PUBLIC_BROADCAST_EXPECTED` | channel only accepts a channel, but a supergroup was passed |

## Related

[`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md) , [`account.getChannelRestrictedStatusEmojis`](../../method/account.getChannelRestrictedStatusEmojis/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
