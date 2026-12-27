[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputUser

# inputUser

Defines a user for further interaction

```tl
inputUser#f21158c6 user_id:long access_hash:long = InputUser;
```

* ID : `#f21158c6`
* Schema : API , Layer 233
* Added : [Layer 33](../../layer/33/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputUser/](https://tl.liveproto.dev/constructor/inputUser/)
* Telegram docs : [core.telegram.org/constructor/inputUser](https://core.telegram.org/constructor/inputUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User identifier |
| `access_hash` | `long` | Required | access\_hash value from the user constructor |

## Type

[`InputUser`](../../type/InputUser/README.md)

Other constructors of this type : [`inputUserEmpty`](../../constructor/inputUserEmpty/README.md) , [`inputUserSelf`](../../constructor/inputUserSelf/README.md) , [`inputUserFromMessage`](../../constructor/inputUserFromMessage/README.md)

## Related

[`inputNotifyUsers`](../../constructor/inputNotifyUsers/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`inputUserEmpty`](../../constructor/inputUserEmpty/README.md) , [`inputUserSelf`](../../constructor/inputUserSelf/README.md) , [`inputUserFromMessage`](../../constructor/inputUserFromMessage/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputPrivacyValueAllowUsers`](../../constructor/inputPrivacyValueAllowUsers/README.md) , [`inputPrivacyValueDisallowUsers`](../../constructor/inputPrivacyValueDisallowUsers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 33](../../layer/33/README.md) : Added
