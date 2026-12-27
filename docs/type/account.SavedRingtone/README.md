[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / SavedRingtone

# account.SavedRingtone

Contains information about a saved notification sound

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.SavedRingtone/](https://tl.liveproto.dev/type/account.SavedRingtone/)
* Telegram docs : [core.telegram.org/type/account.SavedRingtone](https://core.telegram.org/type/account.SavedRingtone)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.savedRingtone`](../../constructor/account.savedRingtone/README.md) | `#b7263f6d` | The notification sound was already in MP3 format and was saved without any modification |
| [`account.savedRingtoneConverted`](../../constructor/account.savedRingtoneConverted/README.md) | `#1f307eb7` | The notification sound was not in MP3 format and was successfully converted and saved, use the returned Document to refer to the notification sound f… |

## Signature

```tl
account.savedRingtone#b7263f6d = account.SavedRingtone;
account.savedRingtoneConverted#1f307eb7 document:Document = account.SavedRingtone;
```

## Used by

### Returned by 1

[`account.saveRingtone`](../../method/account.saveRingtone/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
