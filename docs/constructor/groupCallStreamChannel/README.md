[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / groupCallStreamChannel

# groupCallStreamChannel

Describes an available RTMP stream channel and its current playback timestamp, see playing an RTMP livestream

```tl
groupCallStreamChannel#80eb48af channel:int scale:int last_timestamp_ms:long = GroupCallStreamChannel;
```

* ID : `#80eb48af`
* Schema : API , Layer 233
* Added : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/groupCallStreamChannel/](https://tl.liveproto.dev/constructor/groupCallStreamChannel/)
* Telegram docs : [core.telegram.org/constructor/groupCallStreamChannel](https://core.telegram.org/constructor/groupCallStreamChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | `int` | Required | Stream channel ID, used as a source of the synthetic unified video source group and as [inputGroupCallStream](../../constructor/inputGroupCallStream/README.md).video\_channel when fetching the corresponding video segment |
| `scale` | `int` | Required | Deprecated, ignored by clients : use the media segment duration hardcoded in clients (1000 milliseconds, i.e. scale = 0) instead. Historically, it specified the duration of the media segment to fetch, obtained in milliseconds by bitshifting 1000 to the right scale times: duration\_ms := 1000 \>\> scale |
| `last_timestamp_ms` | `long` | Required | Last seen timestamp to easily start fetching livestream chunks using [inputGroupCallStream](../../constructor/inputGroupCallStream/README.md) |

## Type

[`GroupCallStreamChannel`](../../type/GroupCallStreamChannel/README.md)

## Related

[`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md) , [`channelAdminLogEventActionDiscardGroupCall`](../../constructor/channelAdminLogEventActionDiscardGroupCall/README.md) , [`channelAdminLogEventActionStartGroupCall`](../../constructor/channelAdminLogEventActionStartGroupCall/README.md) , [`channelAdminLogEventActionToggleGroupCallSetting`](../../constructor/channelAdminLogEventActionToggleGroupCallSetting/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
