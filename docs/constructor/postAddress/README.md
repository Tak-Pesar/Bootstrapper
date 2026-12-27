[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / postAddress

# postAddress

Shipping address

```tl
postAddress#1e8caaeb street_line1:string street_line2:string city:string state:string country_iso2:string post_code:string = PostAddress;
```

* ID : `#1e8caaeb`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/postAddress/](https://tl.liveproto.dev/constructor/postAddress/)
* Telegram docs : [core.telegram.org/constructor/postAddress](https://core.telegram.org/constructor/postAddress)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `street_line1` | `string` | Required | First line for the address |
| `street_line2` | `string` | Required | Second line for the address |
| `city` | `string` | Required | City |
| `state` | `string` | Required | State, if applicable (empty otherwise) |
| `country_iso2` | `string` | Required | ISO 3166-1 alpha-2 country code |
| `post_code` | `string` | Required | Address post code |

## Type

[`PostAddress`](../../type/PostAddress/README.md)

## Related

[`suggestedPost`](../../constructor/suggestedPost/README.md) , [`geoPointAddress`](../../constructor/geoPointAddress/README.md) , [`profileTabPosts`](../../constructor/profileTabPosts/README.md) , [`searchPostsFlood`](../../constructor/searchPostsFlood/README.md) , [`textTonAddress`](../../constructor/textTonAddress/README.md) , [`walletUserAddress`](../../constructor/walletUserAddress/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
