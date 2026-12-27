[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / registerDevice

# account.registerDevice

Register device to receive PUSH notifications

```tl
account.registerDevice#ec86017a flags:# no_muted:flags.0?true token_type:int token:string app_sandbox:Bool secret:bytes other_uids:Vector<long> = Bool;
```

* ID : `#ec86017a`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.registerDevice/](https://tl.liveproto.dev/method/account.registerDevice/)
* Telegram docs : [core.telegram.org/method/account.registerDevice](https://core.telegram.org/method/account.registerDevice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_muted` | `true` | Flag `flags.0` | Avoid receiving (silent and invisible background) notifications. Useful to save battery |
| `token_type` | `int` | Required | Device token type, see PUSH updates for the possible values |
| `token` | `string` | Required | Device token, see PUSH updates for the possible values |
| `app_sandbox` | [`Bool`](../../type/Bool/README.md) | Required | If ([boolTrue](../../constructor/boolTrue/README.md)) is transmitted, a sandbox-certificate will be used during transmission |
| `secret` | `bytes` | Required | For FCM and APNS VoIP, optional encryption key used to encrypt push notifications |
| `other_uids` | `Vector<long>` | Required | List of user identifiers of other users currently using the client |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TOKEN_EMPTY` | The specified token is empty |
| 400 | `TOKEN_INVALID` | The provided token is invalid |
| 400 | `TOKEN_TYPE_INVALID` | The specified token type is invalid |
| 400 | `WEBPUSH_AUTH_INVALID` | The specified web push authentication secret is invalid |
| 400 | `WEBPUSH_KEY_INVALID` | The specified web push elliptic curve Diffie-Hellman public key is invalid |
| 400 | `WEBPUSH_TOKEN_INVALID` | The specified web push token is invalid |

## Related

[`account.registerPasskey`](../../method/account.registerPasskey/README.md) , [`account.unregisterDevice`](../../method/account.unregisterDevice/README.md) , [`account.updateDeviceLocked`](../../method/account.updateDeviceLocked/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 103](../../layer/103/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 74](../../layer/74/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 5](../../layer/5/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
