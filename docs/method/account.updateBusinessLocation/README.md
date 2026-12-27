[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateBusinessLocation

# account.updateBusinessLocation

Businesses may advertise their location using this method, see here for more info

```tl
account.updateBusinessLocation#9e6b131a flags:# geo_point:flags.1?InputGeoPoint address:flags.0?string = Bool;
```

* ID : `#9e6b131a`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateBusinessLocation/](https://tl.liveproto.dev/method/account.updateBusinessLocation/)
* Telegram docs : [core.telegram.org/method/account.updateBusinessLocation](https://core.telegram.org/method/account.updateBusinessLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Optional `flags.1` | Optional, contains a set of geographical coordinates |
| `address` | `string` | Optional `flags.0` | Mandatory when setting/updating the location, contains a textual description of the address (max 96 UTF-8 chars) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md) , [`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md) , [`account.updateBusinessWorkHours`](../../method/account.updateBusinessWorkHours/README.md) , [`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
