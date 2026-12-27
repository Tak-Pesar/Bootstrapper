[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBusinessGreetingMessage

# InputBusinessGreetingMessage

Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity period

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBusinessGreetingMessage/](https://tl.liveproto.dev/type/InputBusinessGreetingMessage/)
* Telegram docs : [core.telegram.org/type/InputBusinessGreetingMessage](https://core.telegram.org/type/InputBusinessGreetingMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) | `#0194cb3b` | Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity pe… |

## Signature

```tl
inputBusinessGreetingMessage#194cb3b shortcut_id:int recipients:InputBusinessRecipients no_activity_days:int = InputBusinessGreetingMessage;
```

## Used by

### Accepted by 1

[`account.updateBusinessGreetingMessage`](../../method/account.updateBusinessGreetingMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
