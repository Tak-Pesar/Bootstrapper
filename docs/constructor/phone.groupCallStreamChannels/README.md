[Overview](../../README.md) / [Constructors](../../constructors.md) / [phone](../../constructors.md#phone) / groupCallStreamChannels

# phone.groupCallStreamChannels

Contains the available channels of an RTMP-mode group call, see playing an RTMP livestream

```tl
phone.groupCallStreamChannels#d0e482b2 channels:Vector<GroupCallStreamChannel> = phone.GroupCallStreamChannels;
```

* ID : `#d0e482b2`
* Schema : API , Layer 233
* Added : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phone.groupCallStreamChannels/](https://tl.liveproto.dev/constructor/phone.groupCallStreamChannels/)
* Telegram docs : [core.telegram.org/constructor/phone.groupCallStreamChannels](https://core.telegram.org/constructor/phone.groupCallStreamChannels)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channels` | `Vector<`[`GroupCallStreamChannel`](../../type/GroupCallStreamChannel/README.md)`>` | Required | Available RTMP stream channels; may be empty while the external publisher is not sending media |

## Type

[`phone.GroupCallStreamChannels`](../../type/phone.GroupCallStreamChannels/README.md)

## Related

[`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md) , [`phone.groupCall`](../../constructor/phone.groupCall/README.md) , [`phone.groupCallStars`](../../constructor/phone.groupCallStars/README.md) , [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md) , [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md) , [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
