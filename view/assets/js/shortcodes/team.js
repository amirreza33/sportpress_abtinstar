function playersComponent(teamId) {
    return {
        loading: false,
        loadedOnce: false,
        players: [],
        teamId: teamId,

        get totalPlayers() {
            let count = 0;
            this.players.forEach(m => count += (m.players?.length || 0));
            return count;
        },

        get totalPlayersLabel() {
            return this.totalPlayers.toLocaleString('fa-IR') + ' بازیکن';
        },

        getInitials(name) {
            const parts = (name || '').trim().split(/\s+/);
            if (parts.length === 0 || !parts[0]) return '؟';
            if (parts.length === 1) return parts[0].slice(0, 2);
            return parts[0][0] + ' ' + parts[1][0];
        },

        fetchPlayers() {
            if (this.loadedOnce) return;
            this.loading = true;
            this.loadedOnce = true;

            console.log(config.ajax_url);
            $.ajax({
                url: config.ajax_url,
                method: 'POST',
                data: {
                    action: 'mo_get_team_lineup',
                    team_id: this.teamId
                },
                success: (res) => {
                    if (res.success) {
                        this.players = res.data;
                        console.log(res.data);
                    } else {
                        console.error(res.data?.message || 'خطا در دریافت اطلاعات بازیکنان');
                    }
                },
                error: (err) => {
                    console.error('خطا در ارتباط با سرور:', err);
                },
                complete: () => {
                    this.loading = false;
                }
            });
        }
    }
}
//
// function fetchPlayers(teamId) {
//     console.log(teamId)
//
//     // اگه قبلاً دیتا رو گرفتیم، دوباره ری‌کوئست نزن
//     // if (this.loadedOnce) return;
//
//     // this.loadingPlayers = true;
//     renderPlayersLoading();
//
//     console.log(config.ajax_url);
//     $.ajax({
//         url: config.ajax_url,
//         method: 'POST',
//         data: {
//             action: 'mo_get_team_lineup',
//             team_id: teamId
//         },
//         success: (res) => {
//             if (res.success) {
//                 let players = res.data;
//                 console.log(players)
//                 // this.loadedOnce = true;
//                 renderPlayersTable(res.data);
//
//             } else {
//                 console.error(res.data?.message || 'خطا در دریافت اطلاعات بازیکنان');
//             }
//         },
//         error: (err) => {
//             console.error('خطا در ارتباط با سرور:', err);
//         },
//         complete: () => {
//             // this.loadingPlayers = false;
//         }
//     });
// }
// function getInitials(name) {
//     const parts = (name || '').trim().split(/\s+/);
//     if (parts.length === 0 || !parts[0]) return '؟';
//     if (parts.length === 1) return parts[0].slice(0, 2);
//     return parts[0][0] + ' ' + parts[1][0];
// }
//
// function renderPlayersTable(matches) {
//     const $body = $('#players-body');
//     $body.empty();
//
//     // حالت خالی
//     if (!matches || matches.length === 0) {
//         $('#players-count').text('۰ بازیکن');
//         $body.append(`
//             <div class="flex flex-col items-center gap-3 !py-16 opacity-60">
//                 <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5">
//                     <circle cx="12" cy="8" r="4"/>
//                     <path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>
//                 </svg>
//                 <span class="!text-white !text-[14px]">این تیم هنوز در مسابقه‌ای شرکت نکرده</span>
//             </div>
//         `);
//         return;
//     }
//
//     let total = 0;
//     matches.forEach(function (match) {
//         match.players.forEach(function (player, idx) {
//             total++;
//             const regNo = String(player.id ?? (idx + 1)).padStart(3, '0');
//             const avatarInner = player.avatar_url
//                 ? `<img src="${player.avatar_url}" alt="${player.display_name}" />`
//                 : getInitials(player.display_name);
//
//             const row = `
//                 <div class="row grid grid-cols-12 items-center px-6 py-4" style="border-bottom:1px solid var(--line);">
//                     <div class="stripe"></div>
//                     <div class="col-span-2">
//                         <div class="avatar">${avatarInner}</div>
//                     </div>
//                     <div class="col-span-6">
//                         <div class="font-semibold text-white text-[15px]">${player.display_name}</div>
//
//                     </div>
//                     <div class="col-span-4 flex justify-start">
//                         <span class="badge"><span class="badge-dot"></span>${match.match_title}</span>
//                     </div>
//                 </div>
//             `;
//             $body.append(row);
//         });
//     });
//     $('#players-count').text(total.toLocaleString('fa-IR') + ' بازیکن');
// }
//
// function renderPlayersLoading() {
//     const $body = $('#players-body');
//     $body.empty();
//     for (let i = 0; i < 3; i++) {
//         $body.append(`
//             <div class="row grid grid-cols-12 items-center px-6 py-4" style="border-bottom:1px solid var(--line);">
//                 <div class="col-span-2">
//                     <div class="w-[44px] h-[44px] rounded-full bg-white/10 animate-pulse"></div>
//                 </div>
//                 <div class="col-span-6">
//                     <div class="h-[14px] w-[110px] rounded bg-white/10 animate-pulse mb-2"></div>
//                     <div class="h-[10px] w-[70px] rounded bg-white/10 animate-pulse"></div>
//                 </div>
//                 <div class="col-span-4 flex justify-start">
//                     <div class="h-[24px] w-[60px] rounded bg-white/10 animate-pulse"></div>
//                 </div>
//             </div>
//         `);
//     }
// }
//
