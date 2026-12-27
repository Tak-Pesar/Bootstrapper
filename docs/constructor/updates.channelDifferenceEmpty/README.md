[Overview](../../README.md) / [Constructors](../../constructors.md) / [updates](../../constructors.md#updates) / channelDifferenceEmpty

# updates.channelDifferenceEmpty

There are no new updates

```tl
updates.channelDifferenceEmpty#3e11affb flags:# final:flags.0?true pts:int timeout:flags.1?int = updates.ChannelDifference;
```

* ID : `#3e11affb`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updates.channelDifferenceEmpty/](https://tl.liveproto.dev/constructor/updates.channelDifferenceEmpty/)
* Telegram docs : [core.telegram.org/constructor/updates.channelDifferenceEmpty](https://core.telegram.org/constructor/updates.channelDifferenceEmpty)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `final` | `true` | Flag `flags.0` | Whether there are more updates that must be fetched (always false) |
| `pts` | `int` | Required | The latest PTS |
| `timeout` | `int` | Optional `flags.1` | Clients are supposed to refetch the channel difference after timeout seconds have elapsed, if the user is currently viewing the chat, see here for more info |

## Type

[`updates.ChannelDifference`](../../type/updates.ChannelDifference/README.md)

Other constructors of this type : [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md)

## Related

[`updates.channelDifference`](../../constructor/updates.channelDifference/README.md) , [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md)

## Layer history

* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
