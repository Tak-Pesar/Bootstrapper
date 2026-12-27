[Overview](../../README.md) / [Constructors](../../constructors.md) / [bots](../../constructors.md#bots) / popularAppBots

# bots.popularAppBots

Popular Main Mini Apps, to be used in the apps tab of global search

```tl
bots.popularAppBots#1991b13b flags:# next_offset:flags.0?string users:Vector<User> = bots.PopularAppBots;
```

* ID : `#1991b13b`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/bots.popularAppBots/](https://tl.liveproto.dev/constructor/bots.popularAppBots/)
* Telegram docs : [core.telegram.org/constructor/bots.popularAppBots](https://core.telegram.org/constructor/bots.popularAppBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `next_offset` | `string` | Optional `flags.0` | Offset for pagination |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | The bots associated to each Main Mini App, see here for more info |

## Type

[`bots.PopularAppBots`](../../type/bots.PopularAppBots/README.md)

## Related

[`bots.botInfo`](../../constructor/bots.botInfo/README.md) , [`bots.exportedBotToken`](../../constructor/bots.exportedBotToken/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
