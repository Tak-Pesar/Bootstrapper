[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getNotifySettings

# account.getNotifySettings

Gets current notification settings for a given user/group, from all users/all groups

```tl
account.getNotifySettings#12b3ad31 peer:InputNotifyPeer = PeerNotifySettings;
```

* ID : `#12b3ad31`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getNotifySettings/](https://tl.liveproto.dev/method/account.getNotifySettings/)
* Telegram docs : [core.telegram.org/method/account.getNotifySettings](https://core.telegram.org/method/account.getNotifySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputNotifyPeer`](../../type/InputNotifyPeer/README.md) | Required | Notification source |

## Result

[`PeerNotifySettings`](../../type/PeerNotifySettings/README.md)

Constructors that can be returned : [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`account.getReactionsNotifySettings`](../../method/account.getReactionsNotifySettings/README.md) , [`account.resetNotifySettings`](../../method/account.resetNotifySettings/README.md) , [`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md) , [`account.setReactionsNotifySettings`](../../method/account.setReactionsNotifySettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifyExceptions`](../../method/account.getNotifyExceptions/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getAutoDownloadSettings`](../../method/account.getAutoDownloadSettings/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
