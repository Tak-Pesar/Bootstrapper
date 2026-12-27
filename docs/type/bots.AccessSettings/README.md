[Overview](../../README.md) / [Types](../../types.md) / [bots](../../types.md#bots) / AccessSettings

# bots.AccessSettings

Access restriction settings for a managed bot

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/bots.AccessSettings/](https://tl.liveproto.dev/type/bots.AccessSettings/)
* Telegram docs : [core.telegram.org/type/bots.AccessSettings](https://core.telegram.org/type/bots.AccessSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`bots.accessSettings`](../../constructor/bots.accessSettings/README.md) | `#dd1fbf93` | Access restriction settings for a managed bot |

## Signature

```tl
bots.accessSettings#dd1fbf93 flags:# restricted:flags.0?true add_users:flags.1?Vector<User> = bots.AccessSettings;
```

## Used by

### Returned by 1

[`bots.getAccessSettings`](../../method/bots.getAccessSettings/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
