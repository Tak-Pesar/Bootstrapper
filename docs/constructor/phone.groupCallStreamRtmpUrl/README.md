[Overview](../../README.md) / [Constructors](../../constructors.md) / [phone](../../constructors.md#phone) / groupCallStreamRtmpUrl

# phone.groupCallStreamRtmpUrl

Contains the RTMP publishing URL and secret stream key, see creating and publishing an RTMP livestream

```tl
phone.groupCallStreamRtmpUrl#2dbf3432 url:string key:string = phone.GroupCallStreamRtmpUrl;
```

* ID : `#2dbf3432`
* Schema : API , Layer 233
* Added : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phone.groupCallStreamRtmpUrl/](https://tl.liveproto.dev/constructor/phone.groupCallStreamRtmpUrl/)
* Telegram docs : [core.telegram.org/constructor/phone.groupCallStreamRtmpUrl](https://core.telegram.org/constructor/phone.groupCallStreamRtmpUrl)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | RTMP URL |
| `key` | `string` | Required | Secret stream key |

## Type

[`phone.GroupCallStreamRtmpUrl`](../../type/phone.GroupCallStreamRtmpUrl/README.md)

## Related

[`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md) , [`phone.groupCall`](../../constructor/phone.groupCall/README.md) , [`phone.groupCallStars`](../../constructor/phone.groupCallStars/README.md) , [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md) , [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md) , [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
