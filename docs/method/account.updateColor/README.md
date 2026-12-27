[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateColor

# account.updateColor

Update the accent color and background custom emoji of the current account

```tl
account.updateColor#684d214e flags:# for_profile:flags.1?true color:flags.2?PeerColor = Bool;
```

* ID : `#684d214e`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateColor/](https://tl.liveproto.dev/method/account.updateColor/)
* Telegram docs : [core.telegram.org/method/account.updateColor](https://core.telegram.org/method/account.updateColor)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `for_profile` | `true` | Flag `flags.1` | Whether to change the accent color emoji pattern of the profile page; otherwise, the accent color and emoji pattern of messages will be changed |
| `color` | [`PeerColor`](../../type/PeerColor/README.md) | Optional `flags.2` | ID of the accent color palette to use (not RGB24, see here for more info) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `COLOR_INVALID` | The specified color palette ID was invalid |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Layer history

* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Added
