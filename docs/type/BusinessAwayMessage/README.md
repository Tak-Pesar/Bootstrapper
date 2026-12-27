[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessAwayMessage

# BusinessAwayMessage

Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacation, or in some other custom time period when we cannot immediately answer to the user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessAwayMessage/](https://tl.liveproto.dev/type/BusinessAwayMessage/)
* Telegram docs : [core.telegram.org/type/BusinessAwayMessage](https://core.telegram.org/type/BusinessAwayMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) | `#ef156a5c` | Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacati… |

## Signature

```tl
businessAwayMessage#ef156a5c flags:# offline_only:flags.0?true shortcut_id:int schedule:BusinessAwayMessageSchedule recipients:BusinessRecipients = BusinessAwayMessage;
```

## Used by

### Contained in 1

[`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
