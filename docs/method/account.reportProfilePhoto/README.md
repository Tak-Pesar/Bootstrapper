[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / reportProfilePhoto

# account.reportProfilePhoto

Report a profile photo of a dialog

```tl
account.reportProfilePhoto#fa8cc6f5 peer:InputPeer photo_id:InputPhoto reason:ReportReason message:string = Bool;
```

* ID : `#fa8cc6f5`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.reportProfilePhoto/](https://tl.liveproto.dev/method/account.reportProfilePhoto/)
* Telegram docs : [core.telegram.org/method/account.reportProfilePhoto](https://core.telegram.org/method/account.reportProfilePhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The dialog |
| `photo_id` | [`InputPhoto`](../../type/InputPhoto/README.md) | Required | Dialog photo ID |
| `reason` | [`ReportReason`](../../type/ReportReason/README.md) | Required | Report reason |
| `message` | `string` | Required | Comment for report moderation |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md) , [`account.updateProfile`](../../method/account.updateProfile/README.md) , [`account.setMainProfileTab`](../../method/account.setMainProfileTab/README.md) , [`account.getDefaultGroupPhotoEmojis`](../../method/account.getDefaultGroupPhotoEmojis/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
