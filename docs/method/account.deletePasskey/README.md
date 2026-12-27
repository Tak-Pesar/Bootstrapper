[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / deletePasskey

# account.deletePasskey

Delete a passkey associated to the current account, see here for more info

```tl
account.deletePasskey#f5b5563f id:string = Bool;
```

* ID : `#f5b5563f`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.deletePasskey/](https://tl.liveproto.dev/method/account.deletePasskey/)
* Telegram docs : [core.telegram.org/method/account.deletePasskey](https://core.telegram.org/method/account.deletePasskey)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | Identifier of the passkey to delete, taken from passkey.id, usually obtained using [account.getPasskeys](../../method/account.getPasskeys/README.md) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.getPasskeys`](../../method/account.getPasskeys/README.md) , [`account.registerPasskey`](../../method/account.registerPasskey/README.md) , [`account.initPasskeyRegistration`](../../method/account.initPasskeyRegistration/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
