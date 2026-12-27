[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PhoneCallDiscardReason

# PhoneCallDiscardReason

Why was the phone call discarded?

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PhoneCallDiscardReason/](https://tl.liveproto.dev/type/PhoneCallDiscardReason/)
* Telegram docs : [core.telegram.org/type/PhoneCallDiscardReason](https://core.telegram.org/type/PhoneCallDiscardReason)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phoneCallDiscardReasonMissed`](../../constructor/phoneCallDiscardReasonMissed/README.md) | `#85e42301` | The phone call was missed, see here for more info |
| [`phoneCallDiscardReasonDisconnect`](../../constructor/phoneCallDiscardReasonDisconnect/README.md) | `#e095c1a0` | The phone call was disconnected, see here for more info |
| [`phoneCallDiscardReasonHangup`](../../constructor/phoneCallDiscardReasonHangup/README.md) | `#57adc690` | The phone call was ended normally, see here for more info |
| [`phoneCallDiscardReasonBusy`](../../constructor/phoneCallDiscardReasonBusy/README.md) | `#faf7e8c9` | The phone call was discarded because the user is busy in another call, see here for more info |
| [`phoneCallDiscardReasonMigrateConferenceCall`](../../constructor/phoneCallDiscardReasonMigrateConferenceCall/README.md) | `#9fbbf1f7` | This phone call was migrated to a conference call |

## Signature

```tl
phoneCallDiscardReasonMissed#85e42301 = PhoneCallDiscardReason;
phoneCallDiscardReasonDisconnect#e095c1a0 = PhoneCallDiscardReason;
phoneCallDiscardReasonHangup#57adc690 = PhoneCallDiscardReason;
phoneCallDiscardReasonBusy#faf7e8c9 = PhoneCallDiscardReason;
phoneCallDiscardReasonMigrateConferenceCall#9fbbf1f7 slug:string = PhoneCallDiscardReason;
```

## Used by

### Accepted by 1

[`phone.discardCall`](../../method/phone.discardCall/README.md)

### Contained in 2

[`messageActionPhoneCall`](../../constructor/messageActionPhoneCall/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Added
