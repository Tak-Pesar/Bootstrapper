[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / toggleSponsoredMessages

# account.toggleSponsoredMessages

Disable or re-enable Telegram ads for the current Premium account

```tl
account.toggleSponsoredMessages#b9d9a38d enabled:Bool = Bool;
```

* ID : `#b9d9a38d`
* Schema : API , Layer 233
* Added : [Layer 178](../../layer/178/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.toggleSponsoredMessages/](https://tl.liveproto.dev/method/account.toggleSponsoredMessages/)
* Telegram docs : [core.telegram.org/method/account.toggleSponsoredMessages](https://core.telegram.org/method/account.toggleSponsoredMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Enable or disable ads |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.toggleNoPaidMessagesException`](../../method/account.toggleNoPaidMessagesException/README.md) , [`account.getPaidMessagesRevenue`](../../method/account.getPaidMessagesRevenue/README.md) , [`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Added
