[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / unregisterDevice

# account.unregisterDevice

Deletes a device by its token, stops sending PUSH-notifications to it

```tl
account.unregisterDevice#6a0d3206 token_type:int token:string other_uids:Vector<long> = Bool;
```

* ID : `#6a0d3206`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.unregisterDevice/](https://tl.liveproto.dev/method/account.unregisterDevice/)
* Telegram docs : [core.telegram.org/method/account.unregisterDevice](https://core.telegram.org/method/account.unregisterDevice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `token_type` | `int` | Required | Device token type, see PUSH updates for the possible values |
| `token` | `string` | Required | Device token, see PUSH updates for the possible values |
| `other_uids` | `Vector<long>` | Required | List of user identifiers of other users currently using the client |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TOKEN_INVALID` | The provided token is invalid |

## Related

[`account.registerDevice`](../../method/account.registerDevice/README.md) , [`account.updateDeviceLocked`](../../method/account.updateDeviceLocked/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 74](../../layer/74/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
