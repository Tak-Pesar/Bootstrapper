[Overview](../../README.md) / [Types](../../types.md) / [phone](../../types.md#phone) / GroupCallStreamRtmpUrl

# phone.GroupCallStreamRtmpUrl

RTMP URL and stream key to be used in streaming software

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/phone.GroupCallStreamRtmpUrl/](https://tl.liveproto.dev/type/phone.GroupCallStreamRtmpUrl/)
* Telegram docs : [core.telegram.org/type/phone.GroupCallStreamRtmpUrl](https://core.telegram.org/type/phone.GroupCallStreamRtmpUrl)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md) | `#2dbf3432` | Contains the RTMP publishing URL and secret stream key, see creating and publishing an RTMP livestream |

## Signature

```tl
phone.groupCallStreamRtmpUrl#2dbf3432 url:string key:string = phone.GroupCallStreamRtmpUrl;
```

## Used by

### Returned by 1

[`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
