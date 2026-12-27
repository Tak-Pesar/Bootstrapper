[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getSavedRingtones

# account.getSavedRingtones

Fetch saved notification sounds

```tl
account.getSavedRingtones#e1902288 hash:long = account.SavedRingtones;
```

* ID : `#e1902288`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getSavedRingtones/](https://tl.liveproto.dev/method/account.getSavedRingtones/)
* Telegram docs : [core.telegram.org/method/account.getSavedRingtones](https://core.telegram.org/method/account.getSavedRingtones)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`account.SavedRingtones`](../../type/account.SavedRingtones/README.md)

Constructors that can be returned : [`account.savedRingtonesNotModified`](../../constructor/account.savedRingtonesNotModified/README.md) , [`account.savedRingtones`](../../constructor/account.savedRingtones/README.md)

## Related

[`account.getSavedMusicIds`](../../method/account.getSavedMusicIds/README.md) , [`account.saveRingtone`](../../method/account.saveRingtone/README.md) , [`account.uploadRingtone`](../../method/account.uploadRingtone/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
