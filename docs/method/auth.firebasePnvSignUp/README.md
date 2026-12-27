[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / firebasePnvSignUp

# auth.firebasePnvSignUp

```tl
auth.firebasePnvSignUp#783f6b56 flags:# no_joined_notifications:flags.0?true first_name:string last_name:string = auth.Authorization;
```

* ID : `#783f6b56`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.firebasePnvSignUp/](https://tl.liveproto.dev/method/auth.firebasePnvSignUp/)
* Telegram docs : [core.telegram.org/method/auth.firebasePnvSignUp](https://core.telegram.org/method/auth.firebasePnvSignUp)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `no_joined_notifications` | `true` | Flag `flags.0` |  |
| `first_name` | `string` | Required |  |
| `last_name` | `string` | Required |  |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Related

[`auth.signUp`](../../method/auth.signUp/README.md) , [`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md) , [`auth.initFirebasePnvLogin`](../../method/auth.initFirebasePnvLogin/README.md) , [`auth.signIn`](../../method/auth.signIn/README.md) , [`auth.requestFirebaseSms`](../../method/auth.requestFirebaseSms/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
