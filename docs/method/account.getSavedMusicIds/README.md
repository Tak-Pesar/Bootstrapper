[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getSavedMusicIds

# account.getSavedMusicIds

Fetch the full list of only the IDs of songs currently added to the profile, see here for more info

```tl
account.getSavedMusicIds#e09d5faf hash:long = account.SavedMusicIds;
```

* ID : `#e09d5faf`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getSavedMusicIds/](https://tl.liveproto.dev/method/account.getSavedMusicIds/)
* Telegram docs : [core.telegram.org/method/account.getSavedMusicIds](https://core.telegram.org/method/account.getSavedMusicIds)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash generated from the previously returned list of IDs |

## Result

[`account.SavedMusicIds`](../../type/account.SavedMusicIds/README.md)

Constructors that can be returned : [`account.savedMusicIdsNotModified`](../../constructor/account.savedMusicIdsNotModified/README.md) , [`account.savedMusicIds`](../../constructor/account.savedMusicIds/README.md)

## Related

[`account.getSavedRingtones`](../../method/account.getSavedRingtones/README.md) , [`account.saveMusic`](../../method/account.saveMusic/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
