[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / GroupCallStreamChannel

# GroupCallStreamChannel

Info about an RTMP stream in a group call or livestream

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/GroupCallStreamChannel/](https://tl.liveproto.dev/type/GroupCallStreamChannel/)
* Telegram docs : [core.telegram.org/type/GroupCallStreamChannel](https://core.telegram.org/type/GroupCallStreamChannel)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`groupCallStreamChannel`](../../constructor/groupCallStreamChannel/README.md) | `#80eb48af` | Describes an available RTMP stream channel and its current playback timestamp, see playing an RTMP livestream |

## Signature

```tl
groupCallStreamChannel#80eb48af channel:int scale:int last_timestamp_ms:long = GroupCallStreamChannel;
```

## Used by

### Contained in 1

[`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
