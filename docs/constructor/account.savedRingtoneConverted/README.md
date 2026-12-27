[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / savedRingtoneConverted

# account.savedRingtoneConverted

The notification sound was not in MP3 format and was successfully converted and saved, use the returned Document to refer to the notification sound from now on

```tl
account.savedRingtoneConverted#1f307eb7 document:Document = account.SavedRingtone;
```

* ID : `#1f307eb7`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.savedRingtoneConverted/](https://tl.liveproto.dev/constructor/account.savedRingtoneConverted/)
* Telegram docs : [core.telegram.org/constructor/account.savedRingtoneConverted](https://core.telegram.org/constructor/account.savedRingtoneConverted)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `document` | [`Document`](../../type/Document/README.md) | Required | The converted notification sound |

## Type

[`account.SavedRingtone`](../../type/account.SavedRingtone/README.md)

Other constructors of this type : [`account.savedRingtone`](../../constructor/account.savedRingtone/README.md)

## Related

[`account.savedRingtone`](../../constructor/account.savedRingtone/README.md) , [`account.savedRingtones`](../../constructor/account.savedRingtones/README.md) , [`account.savedRingtonesNotModified`](../../constructor/account.savedRingtonesNotModified/README.md) , [`account.savedMusicIds`](../../constructor/account.savedMusicIds/README.md) , [`account.savedMusicIdsNotModified`](../../constructor/account.savedMusicIdsNotModified/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
