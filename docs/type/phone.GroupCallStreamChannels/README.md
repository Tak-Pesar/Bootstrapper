[Overview](../../README.md) / [Types](../../types.md) / [phone](../../types.md#phone) / GroupCallStreamChannels

# phone.GroupCallStreamChannels

Info about RTMP streams in a group call or livestream

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/phone.GroupCallStreamChannels/](https://tl.liveproto.dev/type/phone.GroupCallStreamChannels/)
* Telegram docs : [core.telegram.org/type/phone.GroupCallStreamChannels](https://core.telegram.org/type/phone.GroupCallStreamChannels)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md) | `#d0e482b2` | Contains the available channels of an RTMP-mode group call, see playing an RTMP livestream |

## Signature

```tl
phone.groupCallStreamChannels#d0e482b2 channels:Vector<GroupCallStreamChannel> = phone.GroupCallStreamChannels;
```

## Used by

### Returned by 1

[`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
