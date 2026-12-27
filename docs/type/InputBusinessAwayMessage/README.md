[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBusinessAwayMessage

# InputBusinessAwayMessage

Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacation, or in some other custom time period when we cannot immediately answer to the user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBusinessAwayMessage/](https://tl.liveproto.dev/type/InputBusinessAwayMessage/)
* Telegram docs : [core.telegram.org/type/InputBusinessAwayMessage](https://core.telegram.org/type/InputBusinessAwayMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) | `#832175e0` | Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacati… |

## Signature

```tl
inputBusinessAwayMessage#832175e0 flags:# offline_only:flags.0?true shortcut_id:int schedule:BusinessAwayMessageSchedule recipients:InputBusinessRecipients = InputBusinessAwayMessage;
```

## Used by

### Accepted by 1

[`account.updateBusinessAwayMessage`](../../method/account.updateBusinessAwayMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
