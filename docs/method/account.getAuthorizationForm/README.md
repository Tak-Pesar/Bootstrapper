[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getAuthorizationForm

# account.getAuthorizationForm

Returns a Telegram Passport authorization form for sharing data with a service

```tl
account.getAuthorizationForm#a929597a bot_id:long scope:string public_key:string = account.AuthorizationForm;
```

* ID : `#a929597a`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getAuthorizationForm/](https://tl.liveproto.dev/method/account.getAuthorizationForm/)
* Telegram docs : [core.telegram.org/method/account.getAuthorizationForm](https://core.telegram.org/method/account.getAuthorizationForm)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_id` | `long` | Required | User identifier of the service's bot |
| `scope` | `string` | Required | Telegram Passport element types requested by the service |
| `public_key` | `string` | Required | Service's public key |

## Result

[`account.AuthorizationForm`](../../type/account.AuthorizationForm/README.md)

Constructors that can be returned : [`account.authorizationForm`](../../constructor/account.authorizationForm/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `PUBLIC_KEY_REQUIRED` | A public key is required |

## Related

[`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.getWebAuthorizations`](../../method/account.getWebAuthorizations/README.md) , [`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md) , [`account.resetAuthorization`](../../method/account.resetAuthorization/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.resetWebAuthorization`](../../method/account.resetWebAuthorization/README.md) , [`account.resetWebAuthorizations`](../../method/account.resetWebAuthorizations/README.md) , [`account.setAuthorizationTTL`](../../method/account.setAuthorizationTTL/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
