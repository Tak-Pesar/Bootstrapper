[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / toggleNoPaidMessagesException

# account.toggleNoPaidMessagesException

Allow a user to send us messages without paying if paid messages are enabled

```tl
account.toggleNoPaidMessagesException#fe2eda76 flags:# refund_charged:flags.0?true require_payment:flags.2?true parent_peer:flags.1?InputPeer user_id:InputUser = Bool;
```

* ID : `#fe2eda76`
* Schema : API , Layer 233
* Added : [Layer 205](../../layer/205/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.toggleNoPaidMessagesException/](https://tl.liveproto.dev/method/account.toggleNoPaidMessagesException/)
* Telegram docs : [core.telegram.org/method/account.toggleNoPaidMessagesException](https://core.telegram.org/method/account.toggleNoPaidMessagesException)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `refund_charged` | `true` | Flag `flags.0` | If set and require\_payment is not set, refunds the amounts the user has already paid us to send us messages (directly or via a monoforum) |
| `require_payment` | `true` | Flag `flags.2` | If set, requires the user to pay in order to send us messages. Can only be set by monoforums, not users, i.e. parent\_peer must be set if this flag is set; users must instead use the [inputPrivacyKeyNoPaidMessages](../../constructor/inputPrivacyKeyNoPaidMessages/README.md) privacy setting to remove a previously added exemption. If not set, allows the user to send us messages without paying (can be unset by both monoforums and users) |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | If set, applies the setting within the monoforum aka direct messages (pass the ID of the monoforum, not the ID of the associated channel) |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user to exempt or unexempt |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PARENT_PEER_INVALID` | The specified parent\_peer is invalid |
| 400 | `UNSUPPORTED` | require\_payment cannot be set by users, only by monoforums: users must instead use the [inputPrivacyKeyNoPaidMessages](../../constructor/inputPrivacyKeyNoPaidMessages/README.md) privacy setting to remove a previously added exemption |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`account.getPaidMessagesRevenue`](../../method/account.getPaidMessagesRevenue/README.md) , [`account.toggleSponsoredMessages`](../../method/account.toggleSponsoredMessages/README.md) , [`account.toggleWebBrowserSettingsException`](../../method/account.toggleWebBrowserSettingsException/README.md) , [`account.getNotifyExceptions`](../../method/account.getNotifyExceptions/README.md) , [`account.deleteAutoSaveExceptions`](../../method/account.deleteAutoSaveExceptions/README.md) , [`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md) , [`account.deleteWebBrowserSettingsExceptions`](../../method/account.deleteWebBrowserSettingsExceptions/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Added
