[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateNotifySettings

# account.updateNotifySettings

Edits notification settings from a given user/group, from all users/all groups

```tl
account.updateNotifySettings#84be5b93 peer:InputNotifyPeer settings:InputPeerNotifySettings = Bool;
```

* ID : `#84be5b93`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateNotifySettings/](https://tl.liveproto.dev/method/account.updateNotifySettings/)
* Telegram docs : [core.telegram.org/method/account.updateNotifySettings](https://core.telegram.org/method/account.updateNotifySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputNotifyPeer`](../../type/InputNotifyPeer/README.md) | Required | Notification source |
| `settings` | [`InputPeerNotifySettings`](../../type/InputPeerNotifySettings/README.md) | Required | Notification settings |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SETTINGS_INVALID` | Invalid settings were provided |

## Related

[`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.resetNotifySettings`](../../method/account.resetNotifySettings/README.md) , [`account.getReactionsNotifySettings`](../../method/account.getReactionsNotifySettings/README.md) , [`account.setReactionsNotifySettings`](../../method/account.setReactionsNotifySettings/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`account.updateWebBrowserSettings`](../../method/account.updateWebBrowserSettings/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
