[Overview](../../README.md) / [Layers](../../layers.md) / Layer 161

# Layer 161

Compared with layer 160

* Date : 2023-08-14
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/dbe7f4288135eeb384024277503a7e0a7fd5413a/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 160](../../layer/160/README.md)
* Next : [Layer 162](../../layer/162/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/161/](https://tl.liveproto.dev/layer/161/)

## Methods `+3 ~6`

### Added 3

```diff
+ contacts.setBlocked#94c65c76 flags:# my_stories_from:flags.0?true id:Vector<InputPeer> limit:int = Bool;
+ stories.activateStealthMode#57bbd166 flags:# past:flags.0?true future:flags.1?true = Updates;
+ stories.sendReaction#49aaa9b3 flags:# add_to_recent:flags.0?true user_id:InputUser story_id:int reaction:Reaction = Updates;
```

[`contacts.setBlocked`](../../method/contacts.setBlocked/README.md) , [`stories.activateStealthMode`](../../method/stories.activateStealthMode/README.md) , [`stories.sendReaction`](../../method/stories.sendReaction/README.md)

### Changed 6

```diff
- contacts.block#68cc1411 id:InputPeer = Bool;
+ contacts.block#2e2e8734 flags:# my_stories_from:flags.0?true id:InputPeer = Bool;
- contacts.getBlocked#f57c350f offset:int limit:int = contacts.Blocked;
+ contacts.getBlocked#9a868f80 flags:# my_stories_from:flags.0?true offset:int limit:int = contacts.Blocked;
- contacts.unblock#bea65d50 id:InputPeer = Bool;
+ contacts.unblock#b550d328 flags:# my_stories_from:flags.0?true id:InputPeer = Bool;
- stories.editStory#2aae7a41 flags:# id:int media:flags.0?InputMedia caption:flags.1?string entities:flags.1?Vector<MessageEntity> privacy_rules:flags.2?Vector<InputPrivacyRule> = Updates;
+ stories.editStory#a9b91ae4 flags:# id:int media:flags.0?InputMedia media_areas:flags.3?Vector<MediaArea> caption:flags.1?string entities:flags.1?Vector<MessageEntity> privacy_rules:flags.2?Vector<InputPrivacyRule> = Updates;
- stories.getStoryViewsList#4b3b5e97 id:int offset_date:int offset_id:long limit:int = stories.StoryViewsList;
+ stories.getStoryViewsList#f95f61a4 flags:# just_contacts:flags.0?true reactions_first:flags.2?true q:flags.1?string id:int offset:string limit:int = stories.StoryViewsList;
- stories.sendStory#424cd47a flags:# pinned:flags.2?true noforwards:flags.4?true media:InputMedia caption:flags.0?string entities:flags.1?Vector<MessageEntity> privacy_rules:Vector<InputPrivacyRule> random_id:long period:flags.3?int = Updates;
+ stories.sendStory#d455fcec flags:# pinned:flags.2?true noforwards:flags.4?true media:InputMedia media_areas:flags.5?Vector<MediaArea> caption:flags.0?string entities:flags.1?Vector<MessageEntity> privacy_rules:Vector<InputPrivacyRule> random_id:long period:flags.3?int = Updates;
```

[`contacts.block`](../../method/contacts.block/README.md) , [`contacts.getBlocked`](../../method/contacts.getBlocked/README.md) , [`contacts.unblock`](../../method/contacts.unblock/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md)

## Constructors `+7 ~8`

### Added 7

```diff
+ inputMediaAreaVenue#b282217f coordinates:MediaAreaCoordinates query_id:long result_id:string = MediaArea;
+ mediaAreaCoordinates#3d1ea4e x:double y:double w:double h:double rotation:double = MediaAreaCoordinates;
+ mediaAreaGeoPoint#df8b3b22 coordinates:MediaAreaCoordinates geo:GeoPoint = MediaArea;
+ mediaAreaVenue#be82db9c coordinates:MediaAreaCoordinates geo:GeoPoint title:string address:string provider:string venue_id:string venue_type:string = MediaArea;
+ storiesStealthMode#712e27fd flags:# active_until_date:flags.0?int cooldown_until_date:flags.1?int = StoriesStealthMode;
+ updateSentStoryReaction#e3a73d20 user_id:long story_id:int reaction:Reaction = Update;
+ updateStoriesStealthMode#2c084dc1 stealth_mode:StoriesStealthMode = Update;
```

[`inputMediaAreaVenue`](../../constructor/inputMediaAreaVenue/README.md) , [`mediaAreaCoordinates`](../../constructor/mediaAreaCoordinates/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`storiesStealthMode`](../../constructor/storiesStealthMode/README.md) , [`updateSentStoryReaction`](../../constructor/updateSentStoryReaction/README.md) , [`updateStoriesStealthMode`](../../constructor/updateStoriesStealthMode/README.md)

### Changed 8

```diff
- stories.allStories#839e0428 flags:# has_more:flags.0?true count:int state:string user_stories:Vector<UserStories> users:Vector<User> = stories.AllStories;
+ stories.allStories#519d899e flags:# has_more:flags.0?true count:int state:string user_stories:Vector<UserStories> users:Vector<User> stealth_mode:StoriesStealthMode = stories.AllStories;
- stories.allStoriesNotModified#47e0a07e state:string = stories.AllStories;
+ stories.allStoriesNotModified#1158fe3e flags:# state:string stealth_mode:StoriesStealthMode = stories.AllStories;
- stories.storyViewsList#fb3f77ac count:int views:Vector<StoryView> users:Vector<User> = stories.StoryViewsList;
+ stories.storyViewsList#46e9b9ec flags:# count:int reactions_count:int views:Vector<StoryView> users:Vector<User> next_offset:flags.0?string = stories.StoryViewsList;
- storyItem#562aa637 flags:# pinned:flags.5?true public:flags.7?true close_friends:flags.8?true min:flags.9?true noforwards:flags.10?true edited:flags.11?true contacts:flags.12?true selected_contacts:flags.13?true id:int date:int expire_date:int caption:flags.0?string entities:flags.1?Vector<MessageEntity> media:MessageMedia privacy:flags.2?Vector<PrivacyRule> views:flags.3?StoryViews = StoryItem;
+ storyItem#44c457ce flags:# pinned:flags.5?true public:flags.7?true close_friends:flags.8?true min:flags.9?true noforwards:flags.10?true edited:flags.11?true contacts:flags.12?true selected_contacts:flags.13?true id:int date:int expire_date:int caption:flags.0?string entities:flags.1?Vector<MessageEntity> media:MessageMedia media_areas:flags.14?Vector<MediaArea> privacy:flags.2?Vector<PrivacyRule> views:flags.3?StoryViews sent_reaction:flags.15?Reaction = StoryItem;
- storyView#a71aacc2 user_id:long date:int = StoryView;
+ storyView#b0bdeac5 flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true user_id:long date:int reaction:flags.2?Reaction = StoryView;
- storyViews#d36760cf flags:# views_count:int recent_viewers:flags.0?Vector<long> = StoryViews;
+ storyViews#c64c0b97 flags:# views_count:int reactions_count:int recent_viewers:flags.0?Vector<long> = StoryViews;
- updatePeerBlocked#246a4b22 peer_id:Peer blocked:Bool = Update;
+ updatePeerBlocked#ebe07752 flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true peer_id:Peer = Update;
- userFull#4fe1cc86 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?UserStories = UserFull;
+ userFull#4fe1cc86 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> wallpaper:flags.24?WallPaper stories:flags.25?UserStories = UserFull;
```

[`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md) , [`stories.storyViewsList`](../../constructor/stories.storyViewsList/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`storyViews`](../../constructor/storyViews/README.md) , [`updatePeerBlocked`](../../constructor/updatePeerBlocked/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Types `+3`

### Added 3

[`MediaArea`](../../type/MediaArea/README.md) , [`MediaAreaCoordinates`](../../type/MediaAreaCoordinates/README.md) , [`StoriesStealthMode`](../../type/StoriesStealthMode/README.md)
