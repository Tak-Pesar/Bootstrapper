[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / getGroupCallStreamChannels

# phone.getGroupCallStreamChannels

```tl
phone.getGroupCallStreamChannels#1ab21940 call:InputGroupCall = phone.GroupCallStreamChannels;
```

* ID : `#1ab21940`
* Schema : API , Layer 233
* Added : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.getGroupCallStreamChannels/](https://tl.liveproto.dev/method/phone.getGroupCallStreamChannels/)
* Telegram docs : [core.telegram.org/method/phone.getGroupCallStreamChannels](https://core.telegram.org/method/phone.getGroupCallStreamChannels)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | RTMP-mode video chat, livestream or live story |

## Result

[`phone.GroupCallStreamChannels`](../../type/phone.GroupCallStreamChannels/README.md)

Constructors that can be returned : [`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 400 | `GROUPCALL_JOIN_MISSING` | You haven't joined this group call |

## Related

[`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md) , [`phone.getGroupCallChainBlocks`](../../method/phone.getGroupCallChainBlocks/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
