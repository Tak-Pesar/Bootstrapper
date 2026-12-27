[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / getGroupCallJoinAs

# phone.getGroupCallJoinAs

Get a list of peers that can be used to join a video chat or livestream , presenting yourself as a specific user/channel

```tl
phone.getGroupCallJoinAs#ef7c213a peer:InputPeer = phone.JoinAsPeers;
```

* ID : `#ef7c213a`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.getGroupCallJoinAs/](https://tl.liveproto.dev/method/phone.getGroupCallJoinAs/)
* Telegram docs : [core.telegram.org/method/phone.getGroupCallJoinAs](https://core.telegram.org/method/phone.getGroupCallJoinAs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The basic group, supergroup or channel whose video chat/livestream we're trying to join; cannot target a live story |

## Result

[`phone.JoinAsPeers`](../../type/phone.JoinAsPeers/README.md)

Constructors that can be returned : [`phone.joinAsPeers`](../../constructor/phone.joinAsPeers/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`phone.saveDefaultGroupCallJoinAs`](../../method/phone.saveDefaultGroupCallJoinAs/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md) , [`phone.joinGroupCallPresentation`](../../method/phone.joinGroupCallPresentation/README.md) , [`phone.getGroupCallChainBlocks`](../../method/phone.getGroupCallChainBlocks/README.md) , [`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Added
