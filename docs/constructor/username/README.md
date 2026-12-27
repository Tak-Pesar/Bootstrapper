[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / username

# username

Contains information about a username

```tl
username#b4073647 flags:# editable:flags.0?true active:flags.1?true deletable:flags.2?true expired:flags.3?true username:string = Username;
```

* ID : `#b4073647`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/username/](https://tl.liveproto.dev/constructor/username/)
* Telegram docs : [core.telegram.org/constructor/username](https://core.telegram.org/constructor/username)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `editable` | `true` | Flag `flags.0` | Whether the username is editable, meaning it wasn't bought on fragment |
| `active` | `true` | Flag `flags.1` | Whether the username is active |
| `deletable` | `true` | Flag `flags.2` |  |
| `expired` | `true` | Flag `flags.3` |  |
| `username` | `string` | Required | The username |

## Type

[`Username`](../../type/Username/README.md)

## Related

[`inputCollectibleUsername`](../../constructor/inputCollectibleUsername/README.md) , [`channelAdminLogEventActionChangeUsername`](../../constructor/channelAdminLogEventActionChangeUsername/README.md) , [`channelAdminLogEventActionChangeUsernames`](../../constructor/channelAdminLogEventActionChangeUsernames/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Added
