[Overview](../../README.md) / [Constructors](../../constructors.md) / [bots](../../constructors.md#bots) / accessSettings

# bots.accessSettings

Access restriction settings for a managed bot

```tl
bots.accessSettings#dd1fbf93 flags:# restricted:flags.0?true add_users:flags.1?Vector<User> = bots.AccessSettings;
```

* ID : `#dd1fbf93`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/bots.accessSettings/](https://tl.liveproto.dev/constructor/bots.accessSettings/)
* Telegram docs : [core.telegram.org/constructor/bots.accessSettings](https://core.telegram.org/constructor/bots.accessSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `restricted` | `true` | Flag `flags.0` | If set, only the owner and the users in add\_users can access the managed bot |
| `add_users` | `Vector<`[`User`](../../type/User/README.md)`>` | Optional `flags.1` | Additional users (max 10, excluding the owner) who can access the managed bot; only present when restricted is set |

## Type

[`bots.AccessSettings`](../../type/bots.AccessSettings/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
