using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Animation;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;

namespace OdIgrackeDoRacunara
{
    /// <summary>
    /// Interaction logic for MainWindow.xaml
    /// </summary>
    public partial class MainWindow : Window
    {
        enum ScaleStates { Up, Down };

        private bool appFirstStart = true;
        private ScaleStates scaleState = ScaleStates.Down;
        public MainWindow()
        {
            InitializeComponent();
        }

        private void Frame_Navigated(object sender, NavigationEventArgs e)
        {
            if (appFirstStart)
            {
                appFirstStart = false;
            }
            else
            {

            }
        }

        private void Frame_Navigating(object sender, NavigatingCancelEventArgs e)
        {
            if (appFirstStart)
            {
                appFirstStart = false;
            }
            else
            {
                Storyboard st = null;

                if (scaleState == ScaleStates.Down)
                {
                    st = TryFindResource("AnimTablaScaleUp") as Storyboard;
                    scaleState = ScaleStates.Up;
                }
                else
                {
                    st = TryFindResource("AnimTablaScaleDown") as Storyboard;
                    scaleState = ScaleStates.Down;
                }
 
                st.Begin();
            }
        }

        private void mainWindow_Loaded(object sender, RoutedEventArgs e)
        {
        }

        private void MainWindow_Closing(object sender, System.ComponentModel.CancelEventArgs e)
        {
            WindowExitApp dialogBox = new WindowExitApp();

            Nullable<bool> dialogResult = dialogBox.ShowDialog();

            if (dialogResult == false)
                e.Cancel = true;
        }
    }
}
