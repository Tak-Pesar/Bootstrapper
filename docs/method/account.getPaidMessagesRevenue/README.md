[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getPaidMessagesRevenue

# account.getPaidMessagesRevenue

Get the number of stars we have received from the specified user thanks to paid messages ; the received amount will be equal to the sent amount multiplied by stars\_paid\_message\_commission\_permille divided by 1000

```tl
account.getPaidMessagesRevenue#19ba4a67 flags:# parent_peer:flags.0?InputPeer user_id:InputUser = account.PaidMessagesRevenue;
```

* ID : `#19ba4a67`
* Schema : API , Layer 233
* Added : [Layer 200](../../layer/200/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getPaidMessagesRevenue/](https://tl.liveproto.dev/method/account.getPaidMessagesRevenue/)
* Telegram docs : [core.telegram.org/method/account.getPaidMessagesRevenue](https://core.telegram.org/method/account.getPaidMessagesRevenue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | If set, can contain the ID of a monoforum (channel direct messages) to obtain the number of stars the user has spent to send us direct messages via the channel |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user that paid to send us messages |

## Result

[`account.PaidMessagesRevenue`](../../type/account.PaidMessagesRevenue/README.md)

Constructors that can be returned : [`account.paidMessagesRevenue`](../../constructor/account.paidMessagesRevenue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PARENT_PEER_INVALID` | The specified parent\_peer is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`account.toggleNoPaidMessagesException`](../../method/account.toggleNoPaidMessagesException/README.md) , [`account.toggleSponsoredMessages`](../../method/account.toggleSponsoredMessages/README.md) , [`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Added
