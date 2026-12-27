[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessGreetingMessage

# BusinessGreetingMessage

Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity period

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessGreetingMessage/](https://tl.liveproto.dev/type/BusinessGreetingMessage/)
* Telegram docs : [core.telegram.org/type/BusinessGreetingMessage](https://core.telegram.org/type/BusinessGreetingMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessGreetingMessage`](../../constructor/businessGreetingMessage/README.md) | `#e519abab` | Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity pe… |

## Signature

```tl
businessGreetingMessage#e519abab shortcut_id:int recipients:BusinessRecipients no_activity_days:int = BusinessGreetingMessage;
```

## Used by

### Contained in 1

[`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
