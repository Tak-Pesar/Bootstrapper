[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / getGroupCallStreamRtmpUrl

# phone.getGroupCallStreamRtmpUrl

Get the RTMP URL and stream key used by the single external streamer that publishes all audio and video for an RTMP-mode video chat, livestream or live story

```tl
phone.getGroupCallStreamRtmpUrl#5af4c73a flags:# live_story:flags.0?true peer:InputPeer revoke:Bool = phone.GroupCallStreamRtmpUrl;
```

* ID : `#5af4c73a`
* Schema : API , Layer 233
* Added : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.getGroupCallStreamRtmpUrl/](https://tl.liveproto.dev/method/phone.getGroupCallStreamRtmpUrl/)
* Telegram docs : [core.telegram.org/method/phone.getGroupCallStreamRtmpUrl](https://core.telegram.org/method/phone.getGroupCallStreamRtmpUrl)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `live_story` | `true` | Flag `flags.0` | Obtain credentials for an RTMP live story instead of a video chat/livestream |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer that will host the RTMP video chat, livestream or live story |
| `revoke` | [`Bool`](../../type/Bool/README.md) | Required | Whether to invalidate the previous stream key and generate a new one, instead of returning the existing key |

## Result

[`phone.GroupCallStreamRtmpUrl`](../../type/phone.GroupCallStreamRtmpUrl/README.md)

Constructors that can be returned : [`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md) , [`phone.getGroupCallChainBlocks`](../../method/phone.getGroupCallChainBlocks/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 139](../../layer/139/README.md) : Added
