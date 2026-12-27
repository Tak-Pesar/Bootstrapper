[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setMainProfileTab

# account.setMainProfileTab

Changes the main profile tab of the current user, see here for more info

```tl
account.setMainProfileTab#5dee78b0 tab:ProfileTab = Bool;
```

* ID : `#5dee78b0`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setMainProfileTab/](https://tl.liveproto.dev/method/account.setMainProfileTab/)
* Telegram docs : [core.telegram.org/method/account.setMainProfileTab](https://core.telegram.org/method/account.setMainProfileTab)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tab` | [`ProfileTab`](../../type/ProfileTab/README.md) | Required | The tab to set as main tab |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.updateProfile`](../../method/account.updateProfile/README.md) , [`account.reportProfilePhoto`](../../method/account.reportProfilePhoto/README.md) , [`account.getDefaultProfilePhotoEmojis`](../../method/account.getDefaultProfilePhotoEmojis/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
