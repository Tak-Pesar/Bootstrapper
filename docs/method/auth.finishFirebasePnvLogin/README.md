[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / finishFirebasePnvLogin

# auth.finishFirebasePnvLogin

```tl
auth.finishFirebasePnvLogin#2c85094c google_token:string = auth.Authorization;
```

* ID : `#2c85094c`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.finishFirebasePnvLogin/](https://tl.liveproto.dev/method/auth.finishFirebasePnvLogin/)
* Telegram docs : [core.telegram.org/method/auth.finishFirebasePnvLogin](https://core.telegram.org/method/auth.finishFirebasePnvLogin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `google_token` | `string` | Required |  |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Related

[`auth.initFirebasePnvLogin`](../../method/auth.initFirebasePnvLogin/README.md) , [`auth.firebasePnvSignUp`](../../method/auth.firebasePnvSignUp/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`auth.initPasskeyLogin`](../../method/auth.initPasskeyLogin/README.md) , [`auth.requestFirebaseSms`](../../method/auth.requestFirebaseSms/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
